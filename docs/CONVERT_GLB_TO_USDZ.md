# GLB → USDZ Conversion Guide (Server-side)

This document describes options for converting GLB/GLTF models to USDZ for iOS Quick Look and how to wire a server-side converter into the project using the `USDZ_CMD` environment variable or the included CLI helper.

Summary of options
- Quick: Manual USDZ files — already supported by admin `Attach USDZ` button.
- Automated (server-side): Use a converter (recommended approaches below) and set `USDZ_CMD` so the `api/convert.php` endpoint and `scripts/convert_model.php` can run conversions.

Files added to this repo
- `api/convert.php` — web endpoint to convert a model by `model_id`.
- `scripts/convert_model.php` — CLI helper to convert a model: `php scripts/convert_model.php <model_id>`.
- `tools/blender_export_usdz.py` — example Blender Python script to export USD (requires Blender with USD support).

How the server API uses converters
- If the environment variable `USDZ_CMD` is set, the converter command template will be used. The template must include `{input}` and `{output}` placeholders. Example:

  - Windows (PowerShell):
    ```powershell
    setx USDZ_CMD "C:\\path\\to\\usdzconvert.exe {input} {output}"
    # Restart Apache/XAMPP after setting system env
    ```

  - Linux/macOS (bash):
    ```bash
    export USDZ_CMD='usdzconvert {input} {output}'
    # Or set it in the Apache/system environment and restart Apache
    ```

- If `USDZ_CMD` is not set, the endpoint will try to detect a binary named `usdzconvert` in `PATH` and run `usdzconvert "input" "output"`.

Recommended conversion pipelines

1) usdzconvert (if available)
- If you have a single-step `usdzconvert` binary on the server, set `USDZ_CMD` to `usdzconvert {input} {output}` or ensure `usdzconvert` is in PATH. The `api/convert.php` will auto-detect and run it.

2) Blender + usdzip (cross-platform)
- Steps:
  1. Install Blender (server must be able to run it headless). Ensure the Blender build supports USD export.
  2. Use the provided `tools/blender_export_usdz.py` to export a USD file from GLB:
     ```bash
     blender --background --python tools/blender_export_usdz.py -- /abs/path/to/input.glb /abs/path/to/output.usd
     ```
  3. Package USD → USDZ using a packager tool such as `usdzip` (from Pixar's USD tools) or other available tools:
     ```bash
     usdzip /abs/path/to/output.usdz /abs/path/to/output.usd
     ```
  4. You can set `USDZ_CMD` to a combined command (example for Linux using a temporary .usd file):
     ```bash
     export USDZ_CMD='bash -lc "blender --background --python /path/to/blender_export_usdz.py -- {input} /tmp/{base}.usd && usdzip {output} /tmp/{base}.usd"'
     ```
  Note: you must replace `{input}` and `{output}` and ensure paths are absolute and writable by Apache.

3) Docker-based converters
- If you prefer not to install conversion tools on the host, you can use a Docker container that has the converter tooling. Mount the uploads folder into the container and run the container to convert the mounted files. Set `USDZ_CMD` to a `docker run --rm -v /abs/uploads:/data converter-image /data/input.glb /data/output.usdz` command template.

Usage examples

- Convert from the web admin UI (Auto Convert USDZ button):
  - Open admin panel, click `Auto Convert USDZ` on a model. The server will attempt conversion and return the `usdz_url` when successful.

- Convert from CLI on the server (useful for batch jobs):
  ```powershell
  php scripts\convert_model.php 3
  ```

Security & resource notes
- Converting 3D assets can be CPU/memory intensive and may take several seconds or minutes depending on model complexity. In production:
  - Prefer running conversions in a separate worker process or queue to avoid blocking web requests.
  - Set sensible file size limits and verify inputs.
  - Ensure converters are executed with least privilege and that uploaded files are validated.

Troubleshooting
- If `api/convert.php` returns a helpful message saying no converter is available, either set `USDZ_CMD` or install a converter binary and ensure it's in PATH.
- Check Apache error logs for any exec/permission errors.

If you want, I can:
- Provide a ready-to-run Dockerfile image that installs Blender + USD tools and exposes a `usdconvert` command, or
- Add a basic conversion worker (PHP CLI) that polls a DB queue to convert files asynchronously.

*** End of document
