<?php
# Copyright (c) 2010 - 2012 Amethyst Reese
# Copyright (c) MantisBT Team - mantisbt-dev@lists.sourceforge.net
# Licensed under the MIT license

use Mantis\Exceptions\ClientException;

/**
 * Command to search for snippets.
 *
 * Caller can provide a search string `query` that will be matched for snippets
 * whose title or content contains the search string. Default is no filtering.
 *
 * Caller can provide a limit on number of snippets return. Default is 10.
 */
class SnippetSearchCommand extends Command {
	/**
	 * Match types constants
	 */
	const MATCH_TYPE_TITLE = 'title';
	const MATCH_TYPE_CONTENT = 'content';

	/**
	 * The current user id
	 *
	 * @var int
	 */
	private int $user_id;

	/**
	 * The search text
	 *
	 * @var string
	 */
	private string $search_text;

	/**
	 * The maximum number of results to return.
	 *
	 * @var int
	 */
	private int $limit;

	/**
	 * Constructor
	 *
	 * @param array $p_data The command data.
	 * @throws ClientException
	 */
	function __construct( array $p_data ) {
		parent::__construct( $p_data );
		$this->user_id = auth_get_current_user_id();
		$this->search_text = $this->query( 'query', '' );
		$this->limit = (int)$this->query( 'limit', 10 );
	}

	/**
	 * Validate the data.
	 *
	 * @return void
	 */
	protected function validate() {
		# There's nothing to validate, but the method must be implemented as the parent is abstract.
	}

	/**
	 * Execute the command.
	 * @return array result
	 * @throws ClientException
	 */
	protected function process() {
		$t_global_snippets_threshold = plugin_config_get( 'use_global_threshold', null, false, NO_USER );
		$t_include_global = access_has_global_level( $t_global_snippets_threshold );

		$t_snippets_result = array();

		$t_snippets = Snippet::load_by_type_user( Snippet::TYPE_STANDARD, $this->user_id, $t_include_global );

		# Include matching snippets up to limit specified
		# - First start with ones where the search text matches the title
		# - Then include ones where the search text matches the content
		$t_match_types = array( self::MATCH_TYPE_TITLE, self::MATCH_TYPE_CONTENT );
		foreach( $t_match_types as $t_match ) {
			foreach( $t_snippets as $t_snippet ) {
				if( isset( $t_snippets_result[$t_snippet->id] ) ) {
					continue;
				}

				if( self::match( $t_snippet, $this->search_text, $t_match ) ) {
					$t_snippets_result[$t_snippet->id] = array(
						'id'   => $t_snippet->id,
						'name' => $t_snippet->name,
						'text' => $t_snippet->value,
						'global' => $t_snippet->user_id == NO_USER,
					);
				}

				if( count( $t_snippets_result ) >= $this->limit ) {
					break 2;
				}
			}
		}

		return array(
			'snippets' => array_values( $t_snippets_result ),
		);
	}

	private static function match( $p_snippet, $p_query, $p_match ) {
		if( is_blank( $p_query ) ) {
			return true;
		}

		if( $p_match == self::MATCH_TYPE_TITLE
			&& mb_stripos( $p_snippet->name, $p_query ) !== false
		) {
			return true;
		}

		if( $p_match == self::MATCH_TYPE_TITLE
			&& mb_stripos( $p_snippet->value, $p_query ) !== false
		) {
			return true;
		}

		return false;
	}
}
