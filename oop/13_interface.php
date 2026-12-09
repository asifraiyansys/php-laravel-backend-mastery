
<?php
    interface Logger {
        public function log(string $message): void;
    }

    class FileLogger implements Logger {
        public function log(string $message): void {
            echo "File: $message\n";
        }
    }

    class DatabaseLogger implements Logger {
        public function log(string $message): void {
            echo "DB: $message\n";
        }
    }

    $fileLogger = new FileLogger();
    $fileLogger->log("Hello from File Logger");

    $databaseLogger = new DatabaseLogger();
    $databaseLogger->log("Hello from Database Logger");
?>
