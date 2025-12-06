FROM blender:latest

# Install zip utility
USER root
RUN apt-get update && apt-get install -y --no-install-recommends \
    zip \
    unzip \
    python3-pip \
 && rm -rf /var/lib/apt/lists/*

# Copy helper scripts
COPY blender_export_usdz.py /usr/local/bin/blender_export_usdz.py
COPY usdconvert.sh /usr/local/bin/usdconvert.sh
RUN chmod +x /usr/local/bin/blender_export_usdz.py /usr/local/bin/usdconvert.sh

ENTRYPOINT ["/usr/local/bin/usdconvert.sh"]
