"""
Blender helper script (example) to import a GLTF/GLB and export USD.

Note: Blender does not provide a direct USDZ packager by default. A common approach is:
 - Export USD (.usdc/.usd) from Blender (requires Blender with USD export enabled),
 - Use Pixar's usdzip or another tool to package .usd/.usdc into .usdz.

Usage (example):
 blender --background --python blender_export_usdz.py -- input.glb output.usd

This script is an example and may need adjustments depending on Blender version and USD setup.
"""

import sys
import os

def main():
    argv = sys.argv
    if '--' in argv:
        argv = argv[argv.index('--')+1:]
    if len(argv) < 2:
        print('Usage: blender --background --python blender_export_usdz.py -- <input.glb> <output.usd>')
        return 2

    input_path = argv[0]
    output_path = argv[1]

    import bpy

    # Clear existing scene
    bpy.ops.wm.read_factory_settings(use_empty=True)

    # Import GLTF/GLB
    try:
        bpy.ops.import_scene.gltf(filepath=input_path)
    except Exception as ex:
        print('Import failed:', ex)
        return 3

    # Optional: adjust scene, materials, scale, etc.

    # Export USD (not USDZ). The USD exporter must be enabled in Blender build.
    try:
        # Use Blender's USD exporter operator if available
        if hasattr(bpy.ops.wm, 'usd_export'):
            bpy.ops.wm.usd_export(filepath=output_path)
        else:
            # Fallback: try exporting to Alembic or OBJ as a fallback (user must adjust)
            print('USD export operator not available in this Blender build.');
            return 5
    except Exception as ex:
        print('USD export failed:', ex)
        return 4

    print('Exported USD to', output_path)
    return 0

if __name__ == '__main__':
    sys.exit(main())
