[中文](README_cn.md) | [English](README.md)

# Simple GA4 — Google Analytics 4 Plugin for Joomla 6

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![Joomla Versions](https://img.shields.io/badge/Joomla-6.x-orange)](https://www.joomla.org/)

A minimal Joomla 6 system plugin that injects the official GA4 `gtag.js` snippet into the `<head>` of frontend HTML pages. It is three files and has no third-party dependencies. Joomla core or template upgrades do not overwrite it, so the same plugin can be installed on several sites, each with its own Measurement ID.

Written for Joomla 6 (developed on 6.2.1). It uses `services/provider.php`, a PSR-4 namespace, and `SubscriberInterface`, and does not depend on the legacy compatibility plugin.

## Features

* **Official snippet only:** On Joomla's `onBeforeCompileHead` event, it writes `https://www.googletagmanager.com/gtag/js` into `<head>`.
* **Frontend HTML only:** The administrator, and non-HTML requests such as RSS, JSON, and AJAX, are skipped.
* **One setting:** the GA4 Measurement ID (`G-XXXXXXXXXX`). Leading and trailing spaces are removed and the value is converted to uppercase.
* **Leave it blank to disable:** If the ID is empty, or is not `G-` followed by letters and digits, no tracking code is output. A test site can keep the field empty.
* **Safe across upgrades:** The code lives in the plugin and does not modify the template `index.php`, so core or template updates do not remove it.

## Requirements

* Joomla 6 (developed on 6.2.1)
* PHP 8 (developed and tested on PHP 8.6)

## Installation

Zip the plugin so that `simplega4.xml` is at the archive root. Do not wrap the files in an extra folder:

```text
plg_system_simplega4.zip
├── simplega4.xml
├── services/
│   └── provider.php
└── src/
    └── Extension/
        └── SimpleGa4.php
```

From the repository root (leave `.git` out of the archive):

```bash
zip -r plg_system_simplega4.zip simplega4.xml services src
```

Windows PowerShell:

```powershell
Compress-Archive -Path simplega4.xml, services, src -DestinationPath plg_system_simplega4.zip
```

Then install it in the Joomla administrator:

1. Log in and go to **System → Install → Extensions**. Upload `plg_system_simplega4.zip`.
2. Go to **System → Manage → Plugins** and search for `simplega4`.
3. Open **plg_system_simplega4**, enter the Measurement ID (for example `G-XXXXXXXXXX`), set the status to **Enabled**, and save.
4. If GA4 code was previously hardcoded in the template or another PHP file, remove it. Otherwise the same page is counted twice.
5. Clear the cache if caching is enabled. Open a frontend page, view the source, and confirm that `<head>` contains `googletagmanager.com/gtag/js?id=G-...`.

## Configuration

| Field | Description |
| :--- | :--- |
| **GA4 Measurement ID** | Enter `G-XXXXXXXXXX`. If it is empty or malformed, no tracking code is output. |

## License

Released under the **MIT License**. See [LICENSE](LICENSE).

## Links

* **SkyTrack Software Studio:** [skytracksoft.com](https://skytracksoft.com) — the plugin author's site. SkyTrack works on ultra-wideband (UWB) positioning. The site explains the principles, system structure, and development of schemes such as TDoA, TWR (ToF), and PDoA.
* **Google Analytics:** [analytics.google.com](https://analytics.google.com/)
