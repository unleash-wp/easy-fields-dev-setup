# Build with an AI assistant

An assistant can write your blocks and fields. There are two ways:

| Way | The assistant can | You need |
|---|---|---|
| [Only files](#way-1-only-files) | Write blocks and check them | An assistant that opens your theme folder |
| [Connected to your site](#way-2-connected-to-your-site) | Also ask your site, show a preview, fill fields and build pages | The plugin MCP Adapter |

Work on a local or staging site, not on the live site.

## Way 1: only files

Open your theme in Claude Code, Cursor or another coding assistant and send:

```text
Read these pages first:
https://github.com/unleash-wp/easy-fields-dev-setup
https://github.com/unleash-wp/easy-fields-dev-setup/blob/main/docs/field-types.md

Build a block with Easy Fields in blocks/team-member/ of this theme.
Fields: photo, name, role (Developer, Designer, Editor), short text, email.
Use only field types and options from the list. No build step, no block.json.
Escape every value you print.

Then run this from the WordPress folder and fix each problem until it exits with 0:
wp easy-fields check wp-content/themes/my-theme/blocks/team-member
```

The check needs WP-CLI. It finds wrong types, wrong options, unknown field names
and values that are not escaped.

## Way 2: connected to your site

Easy Fields tells the assistant which types your site has and checks its work.
It does this with abilities, a feature of WordPress. The plugin
[MCP Adapter](https://wordpress.org/plugins/mcp-adapter/) makes them available to
the assistant.

1. Install and activate **MCP Adapter**.
2. Create a WordPress user for the assistant. The role Editor is enough to build
   blocks and pages.
3. Connect your assistant. [Quick start with AI and MCP](https://support.unleash-wp.com/en/guides/easy-fields/ai-quick-start)
   shows how for local sites, Docker and sites with HTTPS.
4. Ask: `Read easy-fields/get-guide and tell me what Easy Fields offers.`

Then describe what you want:

```text
Read easy-fields/get-guide and easy-fields/describe-site first.

Build a block "Team member" with photo, name, role, short text and email.
Check the fields with easy-fields/validate-definition.
Get the files from easy-fields/scaffold-block and save them in my theme.
Show me the result with easy-fields/render-preview.
```

```text
Create the page "Our team" as a draft with easy-fields/build-page.
Use the block "Team member" three times with sample people.
Run it with dry_run first and show me what would be saved.
```

The handbook lists [every ability](https://support.unleash-wp.com/en/guides/easy-fields/ai-quick-start) and
has two walkthroughs: [a small website](https://support.unleash-wp.com/en/guides/easy-fields/ai-website)
and [a blog theme](https://support.unleash-wp.com/en/guides/easy-fields/ai-blog-theme).

### Ask for your own field type

```text
Read https://github.com/unleash-wp/easy-fields-dev-setup/blob/main/docs/custom-field-type.md
Make a field type acme/level: a number from 1 to 3, shown as three buttons.
Start with easy-fields/scaffold-field-type and save the files as a plugin.
Then use it in a block and check the block folder.
```

## Stay in control

- **Easy Fields writes no files.** It returns the code. The assistant or you save
  it.
- **Read the code** before you keep it. `render.php` runs on your server.
- **Give the user only the rights it needs.** The assistant may do what this user
  may do.
- **Content goes to the AI provider.** Do not let it read personal data.
- **Keep passwords out of the repository.** The connection file holds one.
