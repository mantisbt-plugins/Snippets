# Snippets plugin for MantisBT

Copyright (c) 2010 - 2012  Amethyst Reese - https://noswap.com  
Copyright (c) 2012 - 2026  MantisBT Team - mantisbt-dev@lists.sourceforge.net

Released under the [MIT license](https://opensource.org/licenses/MIT)

See the [Changelog](https://github.com/mantisbt-plugins/snippets/blob/master/CHANGELOG.md).


## Description

Define snippets of text that can be easily pasted into text fields.


## Requirements

The plugin's latest release requires [MantisBT](https://mantisbt.org/) 
version 2.29.0 or higher.

If you need compatibility with older releases of MantisBT, please use [legacy
versions](https://github.com/mantisbt-plugins/snippets/releases) of the plugin, 
as per table below:

| MantisBT version |                                       Plugin version                                        |
|:----------------:|:-------------------------------------------------------------------------------------------:|
|   2.13, < 2.29   |          [2.6.0](https://github.com/mantisbt-plugins/Snippets/releases/tag/v2.6.0)          |
|   2.3, < 2.13    |          [2.5.0](https://github.com/mantisbt-plugins/Snippets/releases/tag/v2.5.0)          |
|    2.0, < 2.3    |          [2.2.0](https://github.com/mantisbt-plugins/Snippets/releases/tag/v2.2.0)          |
|       1.3        | 1.x ([master-1.3.x branch](https://github.com/mantisbt-plugins/snippets/tree/master-1.3.x)) |
|       1.2        |            [0.6](https://github.com/mantisbt-plugins/snippets/releases/tag/v0.6)            |


## Installation

1. Download or clone a copy of the [plugin's code](https://github.com/mantisbt-plugins/snippets).
2. Copy the plugin (the `Snippets/` directory) into your Mantis
   installation's `plugins/` directory.
3. While logged into your Mantis installation as an administrator, go to
   *Manage -> Manage Plugins*.
4. In the *Available Plugins* list, you'll find the *Snippets* plugin;
   click the **Install** link.
5. In the *Installed Plugins* list, click on the **Snippets** plugin to configure it.


## Usage

### Configuration

The following options are available from the plugin's Configuration page:

- **Edit Global Snippets**: Access level required to manage global snippets
  (defaults to ADMINISTRATOR)
- **Use Global Snippets**: Access level required to use global snippets
  (defaults to REPORTER)
- **Edit Own Snippets**: Access level required to manage personal snippets
  (defaults to REPORTER)
- **Use Snippets For**: Specifies where Snippets can be inserted.
  The following fields are available:
  - Note (default)
  - Description
  - Steps To Reproduce
  - Additional Information
  - Reminder
- **Sort order in Snippets selection lists**: Controls the order in which
  Snippets are shown in the selection list. The following options are available:
  - Alphabetic (default)
  - Global snippets first, followed by Personal snippets
  - Personal snippets first, followed by Global snippet

  > [!NOTE
  > Users can override the default Sort order defined by the administrator from
  the *My Snippets* page.


### Managing Snippets

Once the plugin is installed and configured, you need to define at least one
Snippet, otherwise the selection list will not be shown.

- Global snippets can be managed from *Manage > Manage Plugins*.
- Personal (user-specific) snippets can be managed from 
  *My Account > My Snippets*.

The following placeholders are supported in the Snippet's text; they will be
replaced by the corresponding contents when inserted:

| Placeholder  | Description             |
|:------------:|-------------------------|
|    {user}    | your username           |
|  {reporter}  | the bug reporter's name |
|  {handler}   | the bug handler's name  |
|  {project}   | the project name        |

![Create new Snippet screenshot](doc/create_snippet.png)

### Using Snippets

Each configured text field will have a selection list above it, which can be
used to pick the desired Snippet.

![Select Snippet screenshot](doc/usage_1_select_snippet.png)

Once selection is made, the Snippet's text will be inserted in the field at the
current position. If text is currently selected, the Snippet will replace the
selection.

![Snippet inserted screenshot](doc/usage_2_snippet_inserted.png)

By default only the *Bug Note* field is configured to use Snippets.
Other *text* fields (*Description*, *Steps To Reproduce* as well as *Additional
Information*) can be setup to use Snippets via configuration page 
*Manage > Global Snippets > Configuration*.

### REST API

The following public API endpoints can be used to manage Snippets.

Base URL is https://example.com/mantisbt/api/rest/plugins/Snippets

#### GET /search

Search for and return a list of Snippets available to the user.

Parameters:
- `query`: Return only Snippets having a title or contents matching the given
  search string. Default is no filtering.
- `limit`: Limit the number of Snippets returned. Default is 10.

#### GET /

Retrieve the list of Global or the user's Personal Snippets.

Parameters:
- `global`: `true` (or 1) for global Snippets (default), `false` (0) for personal Snippets.

#### POST /

Create a new snippet. Provide data as JSON body

```json
{
  "name": "Snippet's name",
  "text": "Snippet's body",
  "global": true
}
```

Note that *global* is optional and defaults to `true`, which will create a 
a global snippet if unspecified.
If `false`, then a personal Snippet will be created for the user
calling the API endpoint.

#### PUT /{SnippetId}

Update an existing Snippet.

> [!NOTE]
The *global* state cannot be changed.

```json
{
  "name": "New name",
  "text": "New body"
}
```

#### DELETE /{SnippetId}

Delete snippet.


## Support

The following support channels are available if you wish to file a
[bug report](https://github.com/mantisbt-plugins/snippets/issues/new),
or have questions related to use and installation:

  - [GitHub issues tracker](https://github.com/mantisbt-plugins/snippets/issues)
  - MantisBT [Gitter chat room](https://matrix.to/#/#mantisbt-plugins:gitter.im)
