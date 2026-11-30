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

The plugin's update server URL is retained from the previous version:

`https://raw.githubusercontent.com/brianteeman/cleanedit/main/update/manifest.xml`

This allows existing installations to continue checking for updates without having to remove and reinstall the update site.

## Building a New Release

Releases are built and published by the GitHub Actions workflow [Build and publish plugin release](.github/workflows/release.yml).

For each new release:

1. Make and test the changes on a development branch.
2. Merge the changes into `main`.
3. Update the extension version in both places:
   - `plg_system_cleanedit/cleanedit.xml` — the plugin manifest's `<version>` value.
   - `update.xml` — the `<version>` value inside the update entry.
4. Commit and push those version changes to `main`.
5. Create a Git tag using the same version, prefixed with `v`. For example, for version `2.1.0`:

   ```bash
   git checkout main
   git pull
   git tag v2.1.0
   git push origin v2.1.0
   ```

6. GitHub Actions runs automatically when the tag is pushed. It checks out the tagged source, builds `plg_system_cleanedit.zip`, and attaches the package to the matching GitHub Release. If the release does not already exist, the workflow creates it with a title in the format **Clean Edit Plugin v2.1.0**, using the actual tag name in place of `v2.1.0`.

### Manual release steps

No manual ZIP creation or upload is normally required. Check the workflow run under the repository's **Actions** tab and confirm it completes successfully. Then check the matching release under **Releases** and verify that it contains `plg_system_cleanedit.zip`.

If a GitHub Release was created manually before the workflow ran, the workflow uploads the package to that existing release and replaces an asset with the same filename if necessary.

To run the workflow manually (for example, to retry packaging an existing tag), open **Actions → Build and publish plugin release → Run workflow**, enter the tag (such as `v2.1.0`), and start the run. The tag must already exist and point to the source you want to package.

After publishing, Joomla can discover the new version through its extension update check. The update XML uses the latest GitHub Release download URL, so keep the manifest version, update XML version, and release tag in sync.
