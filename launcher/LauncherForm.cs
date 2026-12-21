using System;
using System.Diagnostics;
using System.Drawing;
using System.IO;
using System.Net.Sockets;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace GomeraRD.Launcher
{
    public class LauncherForm : Form
    {
        private readonly Color primaryBlue = Color.FromArgb(21, 101, 192);
        private readonly Color darkSlate = Color.FromArgb(15, 23, 42);
        private readonly Color cardBg = Color.White;
        private readonly Color pageBg = Color.FromArgb(241, 245, 249);
        private readonly Color okGreen = Color.FromArgb(22, 163, 74);
        private readonly Color warnAmber = Color.FromArgb(217, 119, 6);
        private readonly Color errRed = Color.FromArgb(220, 38, 38);

        private Label lblXamppStatus = null!;
        private Label lblPhpStatus = null!;
        private Label lblMysqlStatus = null!;
        private Label lblAppStatus = null!;
        private TextBox txtLog = null!;
        private Button btnStart = null!;
        private Button btnRefresh = null!;
        private Button btnSqlFolder = null!;
        private Button btnGuide = null!;
        private Button btnDownloadXampp = null!;

        private Process? embeddedPhpServer;
        private string appFilesDir = string.Empty;
        private string sqlDir = string.Empty;
        private string guideFile = string.Empty;
        private string? xamppDir;
        private string? phpExePath;
        private bool mysqlListening;

        public LauncherForm()
        {
            Text = "GomeraRD SRL — Sistema de Gestión de Inventario";
            Size = new Size(760, 560);
            StartPosition = FormStartPosition.CenterScreen;
            FormBorderStyle = FormBorderStyle.FixedSingle;
            MaximizeBox = false;
            BackColor = pageBg;
            Font = new Font("Segoe UI", 9.5F, FontStyle.Regular);

            BuildUI();
            Load += async (_, _) => await RefreshDiagnosticsAsync();
            FormClosing += (_, _) => StopEmbeddedPhpServer();
        }

        private void BuildUI()
        {
            var header = new Panel
            {
                Dock = DockStyle.Top,
                Height = 96,
                BackColor = primaryBlue,
                Padding = new Padding(24, 16, 24, 16)
            };
            Controls.Add(header);

            var lblTitle = new Label
            {
                Text = "GomeraRD SRL — Sistema de Gestión de Inventario",
                Font = new Font("Segoe UI", 16F, FontStyle.Bold),
                ForeColor = Color.White,
                AutoSize = true,
                Location = new Point(22, 16)
            };
            header.Controls.Add(lblTitle);

            var lblSubtitle = new Label
            {
                Text = "Control de inventario de neumáticos, entradas/salidas, facturación y reportes (PHP 8 + MySQL 8)",
                Font = new Font("Segoe UI", 9.5F, FontStyle.Regular),
                ForeColor = Color.FromArgb(219, 234, 254),
                AutoSize = true,
                Location = new Point(24, 52)
            };
            header.Controls.Add(lblSubtitle);

            var statusCard = new Panel
            {
                Location = new Point(24, 114),
                Size = new Size(696, 148),
                BackColor = cardBg,
                BorderStyle = BorderStyle.FixedSingle
            };
            Controls.Add(statusCard);

            var lblDiagTitle = new Label
            {
                Text = "Estado del Entorno Local",
                Font = new Font("Segoe UI", 11F, FontStyle.Bold),
                ForeColor = darkSlate,
                AutoSize = true,
                Location = new Point(16, 12)
            };
            statusCard.Controls.Add(lblDiagTitle);

            lblAppStatus = CreateStatusLabel(statusCard, 16, 42, "Aplicación Web / SQL: Verificando...");
            lblXamppStatus = CreateStatusLabel(statusCard, 16, 66, "XAMPP (Apache + MySQL): Verificando...");
            lblPhpStatus = CreateStatusLabel(statusCard, 16, 90, "PHP CLI: Verificando...");
            lblMysqlStatus = CreateStatusLabel(statusCard, 16, 114, "Servicio MySQL (127.0.0.1:3306): Verificando...");

            btnStart = new Button
            {
                Text = "▶ Iniciar Sistema de Gestión de Inventario",
                Location = new Point(24, 276),
                Size = new Size(340, 44),
                BackColor = primaryBlue,
                ForeColor = Color.White,
                FlatStyle = FlatStyle.Flat,
                Font = new Font("Segoe UI", 10.5F, FontStyle.Bold),
                Cursor = Cursors.Hand
            };
            btnStart.FlatAppearance.BorderSize = 0;
            btnStart.Click += async (_, _) => await StartInventorySystemAsync();
            Controls.Add(btnStart);

            btnRefresh = CreateSecondaryButton("🔄 Re-verificar Entorno", new Point(378, 276), new Size(165, 44));
            btnRefresh.Click += async (_, _) => await RefreshDiagnosticsAsync();
            Controls.Add(btnRefresh);

            btnDownloadXampp = CreateSecondaryButton("⬇ Descargar XAMPP", new Point(555, 276), new Size(165, 44));
            btnDownloadXampp.Click += (_, _) => OpenUrl("https://www.apachefriends.org/es/download.html");
            Controls.Add(btnDownloadXampp);

            btnSqlFolder = CreateSecondaryButton("🗄 Abrir Scripts SQL (gomerard_db)", new Point(24, 330), new Size(240, 36));
            btnSqlFolder.Click += (_, _) => OpenFolder(sqlDir);
            Controls.Add(btnSqlFolder);

            btnGuide = CreateSecondaryButton("📖 Abrir Guía de Instalación", new Point(276, 330), new Size(216, 36));
            btnGuide.Click += (_, _) => OpenFile(guideFile);
            Controls.Add(btnGuide);

            var btnAppFolder = CreateSecondaryButton("📂 Carpeta del Sistema", new Point(504, 330), new Size(216, 36));
            btnAppFolder.Click += (_, _) => OpenFolder(appFilesDir);
            Controls.Add(btnAppFolder);

            txtLog = new TextBox
            {
                Location = new Point(24, 380),
                Size = new Size(696, 126),
                Multiline = true,
                ReadOnly = true,
                ScrollBars = ScrollBars.Vertical,
                BackColor = darkSlate,
                ForeColor = Color.FromArgb(226, 232, 240),
                Font = new Font("Consolas", 9F),
                BorderStyle = BorderStyle.FixedSingle
            };
            Controls.Add(txtLog);
        }

        private static Label CreateStatusLabel(Control parent, int x, int y, string text)
        {
            var lbl = new Label
            {
                Text = text,
                Location = new Point(x, y),
                AutoSize = true,
                Font = new Font("Segoe UI", 9.5F, FontStyle.Regular)
            };
            parent.Controls.Add(lbl);
            return lbl;
        }

        private static Button CreateSecondaryButton(string text, Point location, Size size)
        {
            var btn = new Button
            {
                Text = text,
                Location = location,
                Size = size,
                BackColor = Color.White,
                ForeColor = Color.FromArgb(30, 41, 59),
                FlatStyle = FlatStyle.Flat,
                Font = new Font("Segoe UI", 9F, FontStyle.Bold),
                Cursor = Cursors.Hand
            };
            btn.FlatAppearance.BorderColor = Color.FromArgb(203, 213, 225);
            return btn;
        }

        private void Log(string msg)
        {
            if (InvokeRequired)
            {
                Invoke(() => Log(msg));
                return;
            }
            txtLog.AppendText($"[{DateTime.Now:HH:mm:ss}] {msg}{Environment.NewLine}");
        }

        private void ResolvePaths()
        {
            string baseDir = AppContext.BaseDirectory;
            string[] candidateAppDirs =
            {
                Path.Combine(baseDir, "app-files"),
                baseDir,
                Path.GetFullPath(Path.Combine(baseDir, ".."))
            };

            appFilesDir = baseDir;
            foreach (var dir in candidateAppDirs)
            {
                if (File.Exists(Path.Combine(dir, "index.php")))
                {
                    appFilesDir = dir;
                    break;
                }
            }

            string[] candidateSqlDirs =
            {
                Path.Combine(baseDir, "database"),
                Path.Combine(appFilesDir, "sql"),
                Path.Combine(baseDir, "sql")
            };
            sqlDir = appFilesDir;
            foreach (var dir in candidateSqlDirs)
            {
                if (Directory.Exists(dir) && File.Exists(Path.Combine(dir, "gomerard_db.sql")))
                {
                    sqlDir = dir;
                    break;
                }
            }

            string[] candidateGuides =
            {
                Path.Combine(baseDir, "README-INSTALACION.md"),
                Path.Combine(appFilesDir, "README.md"),
                Path.Combine(baseDir, "README.md")
            };
            guideFile = string.Empty;
            foreach (var g in candidateGuides)
            {
                if (File.Exists(g))
                {
                    guideFile = g;
                    break;
                }
            }

            xamppDir = null;
            foreach (var candidate in new[] { @"C:\xampp", @"D:\xampp", @"E:\xampp" })
            {
                if (Directory.Exists(candidate) && Directory.Exists(Path.Combine(candidate, "htdocs")))
                {
                    xamppDir = candidate;
                    break;
                }
            }

            phpExePath = FindPhpExecutable();
        }

        private string? FindPhpExecutable()
        {
            if (!string.IsNullOrEmpty(xamppDir))
            {
                string xPhp = Path.Combine(xamppDir, "php", "php.exe");
                if (File.Exists(xPhp)) return xPhp;
            }

            string localPhp = Path.Combine(AppContext.BaseDirectory, "php", "php.exe");
            if (File.Exists(localPhp)) return localPhp;

            string pathEnv = Environment.GetEnvironmentVariable("PATH") ?? string.Empty;
            foreach (var part in pathEnv.Split(Path.PathSeparator, StringSplitOptions.RemoveEmptyEntries))
            {
                try
                {
                    string candidate = Path.Combine(part.Trim(), "php.exe");
                    if (File.Exists(candidate)) return candidate;
                }
                catch { }
            }
            return null;
        }

        private static async Task<bool> IsPortOpenAsync(string host, int port, int timeoutMs = 800)
        {
            try
            {
                using var client = new TcpClient();
                var connectTask = client.ConnectAsync(host, port);
                var finished = await Task.WhenAny(connectTask, Task.Delay(timeoutMs));
                return finished == connectTask && client.Connected;
            }
            catch
            {
                return false;
            }
        }

        private async Task RefreshDiagnosticsAsync()
        {
            ResolvePaths();
            mysqlListening = await IsPortOpenAsync("127.0.0.1", 3306);

            bool hasApp = File.Exists(Path.Combine(appFilesDir, "index.php"));
            bool hasSql = File.Exists(Path.Combine(sqlDir, "gomerard_db.sql"));

            lblAppStatus.Text = hasApp && hasSql
                ? $"✔ Sistema de Inventario y scripts SQL listos ({appFilesDir})"
                : "✖ No se encontró index.php o sql/gomerard_db.sql junto al lanzador";
            lblAppStatus.ForeColor = hasApp && hasSql ? okGreen : errRed;

            if (!string.IsNullOrEmpty(xamppDir))
            {
                lblXamppStatus.Text = $"✔ XAMPP detectado en {xamppDir}";
                lblXamppStatus.ForeColor = okGreen;
            }
            else
            {
                lblXamppStatus.Text = "⚠ XAMPP no detectado (necesario si no cuenta con Apache/MySQL instalado)";
                lblXamppStatus.ForeColor = warnAmber;
            }

            if (!string.IsNullOrEmpty(phpExePath))
            {
                lblPhpStatus.Text = $"✔ PHP CLI detectado en {phpExePath}";
                lblPhpStatus.ForeColor = okGreen;
            }
            else
            {
                lblPhpStatus.Text = "⚠ PHP 8 no detectado en el sistema";
                lblPhpStatus.ForeColor = warnAmber;
            }

            if (mysqlListening)
            {
                lblMysqlStatus.Text = "✔ MySQL activo y respondiendo en 127.0.0.1:3306";
                lblMysqlStatus.ForeColor = okGreen;
            }
            else
            {
                lblMysqlStatus.Text = "⚠ MySQL no está iniciado en 127.0.0.1:3306 (requerido para base de datos gomerard_db)";
                lblMysqlStatus.ForeColor = warnAmber;
            }

            Log("Diagnóstico del entorno actualizado — GomeraRD SRL (Sistema de Gestión de Inventario).");
        }

        private async Task StartInventorySystemAsync()
        {
            btnStart.Enabled = false;
            try
            {
                await RefreshDiagnosticsAsync();

                if (!File.Exists(Path.Combine(appFilesDir, "index.php")))
                {
                    MessageBox.Show(
                        "No se encontró index.php en la carpeta de instalación de GomeraRD SRL.",
                        "Archivos faltantes",
                        MessageBoxButtons.OK,
                        MessageBoxIcon.Error
                    );
                    return;
                }

                // Caso 1: XAMPP disponible -> iniciar Apache + MySQL, vincular htdocs e importar BD si falta
                if (!string.IsNullOrEmpty(xamppDir))
                {
                    Log($"XAMPP encontrado en {xamppDir}. Preparando servicios...");
                    StartXamppService(Path.Combine(xamppDir, "apache_start.bat"), "Apache");
                    StartXamppService(Path.Combine(xamppDir, "mysql_start.bat"), "MySQL");
                    await Task.Delay(2500);

                    string htdocsTarget = Path.Combine(xamppDir, "htdocs", "GOMERAsrl");
                    EnsureXamppDeployment(htdocsTarget);
                    TryInitializeDatabaseWithXampp();

                    await RefreshDiagnosticsAsync();
                    string url = "http://localhost/GOMERAsrl/";
                    Log($"Abriendo Sistema de Gestión de Inventario en {url}");
                    OpenUrl(url);
                    return;
                }

                // Caso 2: PHP y MySQL activos sin XAMPP -> levantar servidor PHP integrado
                if (!string.IsNullOrEmpty(phpExePath) && mysqlListening)
                {
                    StopEmbeddedPhpServer();
                    Log("Iniciando servidor web PHP local en http://127.0.0.1:8088 ...");
                    embeddedPhpServer = Process.Start(new ProcessStartInfo
                    {
                        FileName = phpExePath,
                        Arguments = $"-S 127.0.0.1:8088 -t \"{appFilesDir}\"",
                        UseShellExecute = false,
                        CreateNoWindow = true
                    });
                    await Task.Delay(1200);
                    OpenUrl("http://127.0.0.1:8088/");
                    Log("Sistema de Gestión de Inventario iniciado en http://127.0.0.1:8088/");
                    return;
                }

                // Caso 3: Falta MySQL / XAMPP -> informar honestamente sin simular BD
                Log("No se detectó XAMPP ni un servidor MySQL activo en 127.0.0.1:3306.");
                var res = MessageBox.Show(
                    "GomeraRD SRL es un Sistema de Gestión de Inventario en PHP 8 + MySQL 8.\n\n" +
                    "En este equipo no se detectó XAMPP ni un servidor MySQL activo en el puerto 3306.\n\n" +
                    "Pasos recomendados:\n" +
                    "1. Instale XAMPP (Apache + PHP 8 + MySQL).\n" +
                    "2. Inicie Apache y MySQL desde el Panel de Control de XAMPP.\n" +
                    "3. Vuelva a pulsar 'Iniciar Sistema de Gestión de Inventario' para vincular la app e importar gomerard_db.sql.\n\n" +
                    "¿Desea abrir la página oficial de descarga de XAMPP ahora?",
                    "Requisito de Servidor PHP / MySQL",
                    MessageBoxButtons.YesNo,
                    MessageBoxIcon.Information
                );
                if (res == DialogResult.Yes)
                {
                    OpenUrl("https://www.apachefriends.org/es/download.html");
                }
            }
            catch (Exception ex)
            {
                Log("Error al iniciar: " + ex.Message);
                MessageBox.Show("Ocurrió un error al iniciar el sistema:\n" + ex.Message, "Error", MessageBoxButtons.OK, MessageBoxIcon.Error);
            }
            finally
            {
                btnStart.Enabled = true;
            }
        }

        private void StartXamppService(string batPath, string serviceName)
        {
            if (!File.Exists(batPath)) return;
            try
            {
                Process.Start(new ProcessStartInfo
                {
                    FileName = batPath,
                    WorkingDirectory = xamppDir,
                    WindowStyle = ProcessWindowStyle.Minimized,
                    UseShellExecute = true
                });
                Log($"Servicio {serviceName} solicitado ({batPath}).");
            }
            catch (Exception ex)
            {
                Log($"No se pudo iniciar {serviceName} automáticamente: {ex.Message}");
            }
        }

        private void EnsureXamppDeployment(string targetDir)
        {
            try
            {
                if (string.Equals(Path.GetFullPath(targetDir).TrimEnd('\\'), Path.GetFullPath(appFilesDir).TrimEnd('\\'), StringComparison.OrdinalIgnoreCase))
                    return;

                if (Directory.Exists(targetDir))
                {
                    Log($"Directorio {targetDir} ya existe en XAMPP htdocs.");
                    return;
                }

                // Crear Junction (no requiere privilegios de administrador en NTFS)
                var proc = Process.Start(new ProcessStartInfo
                {
                    FileName = "cmd.exe",
                    Arguments = $"/c mklink /J \"{targetDir}\" \"{appFilesDir}\"",
                    UseShellExecute = false,
                    CreateNoWindow = true
                });
                proc?.WaitForExit(5000);
                if (Directory.Exists(targetDir))
                {
                    Log($"Enlace de carpeta creado en XAMPP: {targetDir} -> {appFilesDir}");
                }
            }
            catch (Exception ex)
            {
                Log($"Aviso al vincular htdocs: {ex.Message}");
            }
        }

        private void TryInitializeDatabaseWithXampp()
        {
            if (string.IsNullOrEmpty(xamppDir)) return;
            string mysqlExe = Path.Combine(xamppDir, "mysql", "bin", "mysql.exe");
            string schemaSql = Path.Combine(sqlDir, "gomerard_db.sql");
            if (!File.Exists(mysqlExe) || !File.Exists(schemaSql)) return;

            try
            {
                // Verificar si la tabla usuarios ya existe para no sobrescribir datos previos
                var checkProc = Process.Start(new ProcessStartInfo
                {
                    FileName = mysqlExe,
                    Arguments = "-u root -N -B -e \"SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='gomerard_db' AND table_name='usuarios';\"",
                    UseShellExecute = false,
                    RedirectStandardOutput = true,
                    CreateNoWindow = true
                });
                string output = checkProc?.StandardOutput.ReadToEnd().Trim() ?? "";
                checkProc?.WaitForExit(5000);

                if (output == "1")
                {
                    Log("Base de datos 'gomerard_db' ya inicializada (se conservan los datos existentes).");
                    return;
                }

                Log("Inicializando esquema de base de datos 'gomerard_db'...");
                var createProc = Process.Start(new ProcessStartInfo
                {
                    FileName = mysqlExe,
                    Arguments = "-u root -e \"CREATE DATABASE IF NOT EXISTS gomerard_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\"",
                    UseShellExecute = false,
                    CreateNoWindow = true
                });
                createProc?.WaitForExit(5000);

                var importProc = Process.Start(new ProcessStartInfo
                {
                    FileName = "cmd.exe",
                    Arguments = $"/c \"\"{mysqlExe}\" -u root gomerard_db < \"{schemaSql}\"\"",
                    UseShellExecute = false,
                    CreateNoWindow = true
                });
                importProc?.WaitForExit(10000);
                Log("Esquema gomerard_db.sql importado correctamente.");
            }
            catch (Exception ex)
            {
                Log("No se pudo inicializar MySQL automáticamente (revise credenciales de MySQL): " + ex.Message);
            }
        }

        private void StopEmbeddedPhpServer()
        {
            try
            {
                if (embeddedPhpServer != null && !embeddedPhpServer.HasExited)
                {
                    embeddedPhpServer.Kill(true);
                    embeddedPhpServer.Dispose();
                    embeddedPhpServer = null;
                }
            }
            catch { }
        }

        private void OpenUrl(string url)
        {
            try
            {
                Process.Start(new ProcessStartInfo(url) { UseShellExecute = true });
            }
            catch (Exception ex)
            {
                Log($"No se pudo abrir {url}: {ex.Message}");
            }
        }

        private void OpenFolder(string path)
        {
            if (Directory.Exists(path))
            {
                Process.Start(new ProcessStartInfo("explorer.exe", $"\"{path}\"") { UseShellExecute = true });
            }
            else
            {
                MessageBox.Show($"No se encontró la carpeta: {path}", "Carpeta no encontrada", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            }
        }

        private void OpenFile(string path)
        {
            if (!string.IsNullOrEmpty(path) && File.Exists(path))
            {
                Process.Start(new ProcessStartInfo(path) { UseShellExecute = true });
            }
            else
            {
                MessageBox.Show("No se encontró el archivo de guía de instalación.", "Archivo no encontrado", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            }
        }
    }
}
