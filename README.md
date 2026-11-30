# Clean Edit for Joomla

A Joomla 6 system plugin that makes editing articles and modules in the frontend of your Joomla website distraction free.

## Features

Clean Edit provides two editing modes:

- **Full Screen** – opens the editing form using Joomla's component layout, without the surrounding site template.
- **Template** – uses the selected frontend template style when editing.

The plugin supports frontend article editing and frontend module editing.

## Configuration

Select the editing mode and, when using Template mode, choose the template style to use.

The existing plugin parameter names and values are retained so that the configuration can be carried forward when upgrading from the previous version.

## How It Works

The plugin subscribes to Joomla's `onAfterRoute` event. It only acts on frontend requests for:

- Article editing (`com_content`, `layout=edit`) when an article ID is present.
- Module editing (`com_config`, `view=modules`).

For matching requests, it sets the selected template style. In Full Screen mode it also sets Joomla's `tmpl` request value to `component`.

Other requests are left unchanged.

## Requirements

- Joomla 6.
- PHP version supported by the installed Joomla version.
- The Clean Edit system plugin enabled on the site.

## Update Server

The plugin registers its update site in the installation manifest. Joomla checks the update metadata in [update.xml](update.xml), which points to the installable ZIP attached to the latest [GitHub Release](https://github.com/brianteeman/cleanedit/releases).

The ZIP attached to a release is the Joomla installation package. The automatically generated GitHub source archives are not installable plugin packages.

## Building a New Release

Releases are built and published by the GitHub Actions workflow [Build and publish plugin release](.github/workflows/release.yml).

For each new release:

1. Make and test changes on a development branch.
2. Merge the changes into `main`.
3. Update the extension version in both places:
   - `plg_system_cleanedit/cleanedit.xml` — the plugin manifest's `<version>` value.
   - `update.xml` — the `<version>` value inside the update entry.
4. Commit and push those version changes to `main`.
5. Create a Git tag using the same version, prefixed with `v`, for example `v2.0.0`.
6. Push the tag. GitHub Actions builds `plg_system_cleanedit.zip` and attaches it to the matching GitHub Release.

Check the workflow run under **Actions** and verify that the release contains `plg_system_cleanedit.zip`.
