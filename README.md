# Nori - conv wrapper for multiple databases

![Packagist Version](https://img.shields.io/packagist/v/il-masaru-yamagishi/nori) ![Packagist Downloads](https://img.shields.io/packagist/dm/il-masaru-yamagishi/nori) ![GitHub License](https://img.shields.io/github/license/il-masaru-yamagishi/nori) ![GitHub Actions Workflow Status](https://img.shields.io/github/actions/workflow/status/il-masaru-yamagishi/nori/continuous-integration.yaml)

[howyi/conv](https://github.com/howyi/conv/) wrapper, it supports laravel 10+
and multiple databases.

## Requirements

- PHP 8.1, 8.2, 8.3, 8.4
- Laravel 10, 11, 12
- MySQL 5.7, 8.0, 8.4
- MariaDB 10, 11, 12

**WARNING: This library only supports MySQL/MariaDB. Other MySQL-compatible(like TiDB, Google Cloud SQL, ...) databases are not tested.**

## Development

Using DevContainers with [vscode](https://code.visualstudio.com/) and
[vscode Remote extension](https://vscode.dev/redirect?url=vscode://extension/ms-vscode-remote.vscode-remote-extensionpack)

[![Open this repository in Dev Containers](https://img.shields.io/static/v1?label=Dev%20Containers&message=Open&color=blue)](https://vscode.dev/redirect?url=vscode://ms-vscode-remote.remote-containers/cloneInVolume?url=https://github.com/il-masaru-yamagishi/nori)

```bash
$ composer install
$ composer test
```

### NOTICE: in Windows and WSL2

You must add to this in settings.json before opening devcontainer.

```json
{
    "dev.containers.executeInWSL": true
}
```
