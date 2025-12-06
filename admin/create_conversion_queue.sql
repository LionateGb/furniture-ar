-- SQL to create the conversion_queue table for async GLB→USDZ jobs
CREATE TABLE IF NOT EXISTS conversion_queue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    model_id INT NOT NULL,
    status ENUM('pending','processing','success','error') NOT NULL DEFAULT 'pending',
    requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    started_at DATETIME NULL,
    finished_at DATETIME NULL,
    log TEXT,
    usdz_url VARCHAR(255),
    FOREIGN KEY (model_id) REFERENCES furniture_models(id) ON DELETE CASCADE
);
