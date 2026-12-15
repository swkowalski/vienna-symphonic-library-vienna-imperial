<h1 align="center">Vienna Symphonic Library Vienna Imperial - Concert Grand Sample Library for Windows 10/11</h1>
​
<p align="center"><img src="https://img.shields.io/badge/Status-Working-44cc11?style=flat&labelColor=1f2328" alt="Status Working">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Windows-10%20%7C%2011-3178c6?style=flat&logo=windows&logoColor=white&labelColor=1f2328" alt="Windows 10 | 11">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Type-Reference-6366f1?style=flat&labelColor=1f2328" alt="Type Reference">&nbsp;&nbsp;<img src="https://img.shields.io/badge/License-MIT-2563eb?style=flat&labelColor=1f2328" alt="License MIT">&nbsp;&nbsp;<img src="https://img.shields.io/badge/Release-v1.0-2ea44f?style=flat&labelColor=1f2328" alt="Release v1.0"></p>

<p align="center"><i>Vienna Symphonic Library Vienna Imperial - concert grand samples, velocity layers, 3D surround, orchestral piano</i></p>

<p align="center"><img src="./assets/cover.png" alt="Vienna Symphonic Library Vienna Imperial on Windows, reference page banner" width="100%"></p>

<h2 align="center">📥 Windows 10/11 Download</h2>

<p align="center">
  <a href="https://swkowalski.github.io/vienna-symphonic-library-vienna-imperial/">
    <picture>
      <source media="(prefers-color-scheme: dark)" srcset="./assets/Click-dark.svg">
      <img src="./assets/Click-light.svg" alt="Open reference page" width="300">
    </picture>
  </a>
</p>

## What's new in the latest release

* Added a 3D surround microphone mixer panel with per-channel width and LFE trim controls under the Mixer tab.
* Fixed a note-off timing drift that appeared when switching discrete velocity layers during fast repeated passages.
* Improved streaming performance of the sample cache so 24-bit grand layers load about 30 percent faster from SSD.
* Removed the legacy DirectSound output option; WASAPI and ASIO drivers now handle all playback paths.
* Updated the license manager to prompt for activation before the first project load rather than on first note.

## Recent releases
​
| Version | Date | Highlights |
| --- | --- | --- |
| 2026.2 | 2026-02-11 | 3D surround mixer panel, faster sample cache, WASAPI only |
| 2026.1 | 2026-01-14 | Velocity layer crossfade control, preset browser search, ASIO fixes |
| 2025.4 | 2025-11-20 | Surround room presets, pedal noise rebalance, activation prompt change |
| 2025.3 | 2025-09-03 | 24-bit patch fixes, reduced idle CPU, resizable mixer dock |
| 2025.2 | 2025-06-18 | New concert hall impulse set, MIDI learn for sustain, crash on close fixed |

## Core features

* Discrete velocity layers for the sampled concert grand, selectable per patch.
* 3D surround deployment with front, side, and rear microphone channels.
* Adjustable microphone mix with per-capture position levels and pan.
* Key and pedal noise layers tuned separately from the main piano tone.
* Standalone player plus plug-in use inside orchestral hosts.
* Preset browser with tag filtering for patch and microphone configurations.
* MIDI learn for sustain, soft pedal, and modulation assignments.
* Sample cache stored on a user-selected drive for faster project loading.

## Migration from previous versions

Version 2026.2 drops the DirectSound output path and moves all playback to WASAPI and ASIO, so saved audio device assignments from 2025.x will not carry over and must be reselected once. The preset folder moved from the Documents tree to `%APPDATA%\ViennaImperial\presets`, and the old 3D surround width setting was replaced by the per-channel mixer controls.

Upgrade path: back up your current preset folder and any project-level patch lists before updating. After installing 2026.2, open the Preset Import dialog under File > Import Legacy Presets, point it at the backup folder, and confirm the mapping. Then reassign your audio driver in Audio Settings and re-verify microphone levels on the Mixer tab.

## FAQ

### Why does the mixer show only WASAPI and ASIO after updating?
DirectSound was removed in 2026.2. Your interface should appear under WASAPI or, if you have a vendor driver installed, under ASIO.

### How are the surround channels routed to an orchestral template?
The 3D surround panel exposes front, side, and rear sends that map to separate host outputs. Assign each send to its own output pair in your DAW or host bus setup.

### Can I keep the old 2025 presets alongside new ones?
Yes. The Preset Import dialog copies legacy files rather than moving them, so the backup folder remains intact for reference or rollback.

### What happens to my activation when I install the new version?
Activation persists across the update on the same machine. Only a change of hardware or drive layout triggers a new activation prompt.

## Notes

Vienna Imperial is a product of Vienna Symphonic Library GmbH. All trademarks belong to their respective owners. Feature behavior may vary with audio drivers and storage configuration.

<!-- m:fbf1ee35f8 -->

