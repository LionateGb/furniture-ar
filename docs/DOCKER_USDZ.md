# Docker USDZ Converter (example)

This document explains how to build and run the example Docker image included in `tools/docker-usdz/`. The image bundles Blender and a helper script that exports USD and packages it into a `.usdz` archive (naive zip approach). Use this to run conversions without installing Blender on your host.

Important caveats
- This example is a starting point. Packaging USD → USDZ is non-trivial; the provided `usdconvert.sh` uses a naive zip method and may not produce fully compatible USDZ in all cases. For production use, prefer a tested packager (e.g., Pixar's `usdzip` or an official tool).
- The container uses the official `blender` image; ensure the Blender build includes USD export support if you need `.usd` output.

Build the image

From the project root run:

```bash
docker build -t furniture-usdz-converter ./tools/docker-usdz
```

Run a conversion (example)

You must mount the uploads directory into the container so the converter can read the GLB and write the USDZ. Use absolute host paths.

Example (Linux/macOS):

```bash
docker run --rm -v /absolute/path/to/furniture-ar/uploads/models:/data furniture-usdz-converter /data/chair.glb /data/chair.usdz
```

Example (Windows PowerShell), using the workspace path:

```powershell
docker run --rm -v C:\xampp\htdocs\furniture-ar\uploads\models:/data furniture-usdz-converter /data/chair.glb /data/chair.usdz
```

Using `USDZ_CMD` with Docker (so `api/convert.php` can run it)

Set `USDZ_CMD` to a docker run template that mounts your uploads folder. Replace the host path with an absolute path on the host.

Windows PowerShell example (set once, then restart Apache/XAMPP):

```powershell
setx USDZ_CMD "docker run --rm -v C:\\xampp\\htdocs\\furniture-ar\\uploads\\models:/data furniture-usdz-converter /data/{input_basename} /data/{output_basename}"
```

Linux example (bash):

```bash
export USDZ_CMD='docker run --rm -v /absolute/path/to/furniture-ar/uploads/models:/data furniture-usdz-converter /data/{input_basename} /data/{output_basename}'
```

Notes about templates
- `api/convert.php` expects `{input}` and `{output}` placeholders. However when using Docker run with volume mounts inside a template you must translate host paths to container paths. The example above uses `{input_basename}` and `{output_basename}` as placeholders—you can adapt the `api/convert.php` or set `USDZ_CMD` to a full command with `{input}` and `{output}` (absolute paths) if easier.

Recommended production improvements
- Use a proper USDZ packager instead of naive zip.
- Run conversions in a worker/queue (avoid long web requests). I can add a PHP worker that polls a queue table and runs conversions via `USDZ_CMD`.
- Limit file sizes, sanitize inputs, and run conversions in a resource-controlled environment.

If you want, I will now:
- A) Provide a small Dockerfile + build script that includes a proper USD packager (if you want that, I'll prepare a tested image), or
- B) Add an async worker (PHP CLI) that polls a DB queue and converts files using `USDZ_CMD`, or
- C) Add UI to display conversion logs in admin panel.
