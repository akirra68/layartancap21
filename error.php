<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Error - LAYARTANCAP21</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='12' fill='%230f172a'/%3E%3Cpath d='M12 24h40v24H12z' fill='%231e293b'/%3E%3Cpath d='M12 24l20-12 20 12' fill='%230f172a' stroke='%2338bdf8' stroke-width='3'/%3E%3Ctext x='15' y='42' font-family='Arial' font-weight='900' font-size='18' fill='%23ffffff'%3ELT%3C/text%3E%3Ctext x='36' y='42' font-family='Arial' font-weight='900' font-size='18' fill='%23f87171'%3E21%3C/text%3E%3C/svg%3E">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #0f172a;
            color: #e2e8f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .error-container {
            max-width: 900px;
            width: 95%;
            background: #1e293b;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            border: 1px solid #334155;
        }

        .error-header {
            background: #7f1d1d;
            padding: 20px 30px;
            border-bottom: 1px solid #991b1b;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .error-header h3 {
            margin: 0;
            font-weight: 800;
            color: #fca5a5;
            letter-spacing: 1px;
        }

        .error-body {
            padding: 30px;
        }

        .code-block {
            background: #000000;
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.9rem;
            color: #38bdf8;
            overflow-x: auto;
            border: 1px solid #334155;
            margin-top: 15px;
        }

        .code-block span.highlight {
            color: #f87171;
            font-weight: bold;
        }

        .action-buttons {
            padding: 20px 30px;
            background: #0f172a;
            border-top: 1px solid #334155;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }
    </style>
</head>

<body>
    <div class="error-container">
        <div class="error-header">
            <i class="fa-solid fa-triangle-exclamation fs-1 text-danger"></i>
            <div>
                <h3>SYSTEM FATAL ERROR</h3>
                <small class="text-white opacity-75">Script execution has been halted for system security reasons.</small>
            </div>
        </div>

        <div class="error-body">
            <h5 class="fw-bold mb-3 text-white"><i class="fa-solid fa-bug text-danger me-2"></i> Error Details:</h5>

            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <div class="p-3 bg-dark rounded border border-secondary">
                        <small class="text-muted text-uppercase fw-bold d-block mb-1">Error Message (Exception Message)</small>
                        <span class="fs-6 fw-bold text-danger"><?= htmlspecialchars($err_msg ?? 'Unknown Error'); ?></span>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="p-3 bg-dark rounded border border-secondary h-100">
                        <small class="text-muted text-uppercase fw-bold d-block mb-1">File Location (Source)</small>
                        <span class="text-info"><?= htmlspecialchars($err_file ?? 'Unknown File'); ?></span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-dark rounded border border-secondary h-100">
                        <small class="text-muted text-uppercase fw-bold d-block mb-1">Line Number</small>
                        <span class="fs-5 fw-bold text-warning">Line <?= htmlspecialchars($err_line ?? '0'); ?></span>
                    </div>
                </div>
            </div>

            <!-- Bagian Stack Trace -->
            <h6 class="fw-bold text-muted mb-2"><i class="fa-solid fa-layer-group me-2"></i> Stack Trace Diagnosis:</h6>
            <div class="code-block">
                <?= nl2br(htmlspecialchars($err_trace ?? 'No trace available.')); ?>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="action-buttons">
            <button onclick="window.history.back()" class="btn btn-outline-light fw-bold"><i class="fa-solid fa-arrow-left me-2"></i> Go Back</button>
            <a href="index.php" class="btn btn-primary fw-bold"><i class="fa-solid fa-rotate-right me-2"></i> Reload Dashboard</a>
        </div>
    </div>

</body>

</html>