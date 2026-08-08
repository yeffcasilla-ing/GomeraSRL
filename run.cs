using System;
using System.Diagnostics;
using System.IO;
using System.Threading;

class Program
{
    static void Main(string[] args)
    {
        Console.Title = "GomeraRD SRL - Lanzador";
        Console.WriteLine("==================================================");
        Console.WriteLine("   INICIANDO EL SISTEMA GOMERARD SRL...");
        Console.WriteLine("==================================================");
        Console.WriteLine();
        
        string xamppPath = @"C:\xampp";
        string apacheStart = Path.Combine(xamppPath, "xampp_start.exe");
        string mysqlStart = ""; // xampp_start.exe starts both usually, but we can also use apache_start.bat and mysql_start.bat
        
        string apacheBat = Path.Combine(xamppPath, "apache_start.bat");
        string mysqlBat = Path.Combine(xamppPath, "mysql_start.bat");

        if (File.Exists(apacheBat) && File.Exists(mysqlBat))
        {
            Console.WriteLine("[1/3] Iniciando servicios de Apache y MySQL...");
            
            try 
            {
                ProcessStartInfo apacheInfo = new ProcessStartInfo();
                apacheInfo.FileName = apacheBat;
                apacheInfo.WindowStyle = ProcessWindowStyle.Minimized;
                Process.Start(apacheInfo);
                
                ProcessStartInfo mysqlInfo = new ProcessStartInfo();
                mysqlInfo.FileName = mysqlBat;
                mysqlInfo.WindowStyle = ProcessWindowStyle.Minimized;
                Process.Start(mysqlInfo);
                
                Thread.Sleep(3000); // Wait for services to start
            }
            catch (Exception)
            {
                Console.WriteLine("Error al iniciar los servicios, asegurese de tener XAMPP instalado.");
            }
            
            Console.WriteLine("[2/3] Verificando base de datos...");
            try
            {
                string mysqlExe = Path.Combine(xamppPath, @"mysql\bin\mysql.exe");
                string sqlFile = Path.Combine(AppDomain.CurrentDomain.BaseDirectory, @"sql\gomerard_db.sql");
                if (File.Exists(mysqlExe) && File.Exists(sqlFile))
                {
                    // Create DB if not exists
                    ProcessStartInfo createDb = new ProcessStartInfo();
                    createDb.FileName = mysqlExe;
                    createDb.Arguments = "-u root -e \"CREATE DATABASE IF NOT EXISTS gomerard_db;\"";
                    createDb.WindowStyle = ProcessWindowStyle.Hidden;
                    Process.Start(createDb).WaitForExit();
                    
                    // Import SQL
                    ProcessStartInfo importDb = new ProcessStartInfo();
                    importDb.FileName = "cmd.exe";
                    importDb.Arguments = string.Format("/c \"\"{0}\" -u root gomerard_db < \"{1}\"\"", mysqlExe, sqlFile);
                    importDb.WindowStyle = ProcessWindowStyle.Hidden;
                    Process.Start(importDb).WaitForExit();
                }
            }
            catch (Exception)
            {
                Console.WriteLine("Nota: No se pudo verificar la base de datos de forma automatica.");
            }
        }
        else
        {
            Console.WriteLine("PRECAUCION: No se encontro XAMPP en C:\\xampp.");
            Console.WriteLine("Asegurese de haber ejecutado instalar.bat para preparar el entorno.");
            Console.WriteLine();
        }
        
        Console.WriteLine("[3/3] Abriendo aplicacion en el navegador...");
        try
        {
            ProcessStartInfo browserInfo = new ProcessStartInfo("http://localhost/GOMERAsrl/");
            browserInfo.UseShellExecute = true;
            Process.Start(browserInfo);
        }
        catch (Exception ex)
        {
            Console.WriteLine("No se pudo abrir el navegador de forma automatica.");
            Console.WriteLine("Por favor, ingrese manualmente a: http://localhost/GOMERAsrl/");
        }
        
        Console.WriteLine();
        Console.WriteLine("==================================================");
        Console.WriteLine("   SISTEMA INICIADO CON EXITO!");
        Console.WriteLine("==================================================");
        Console.WriteLine("Puede cerrar esta ventana...");
        Thread.Sleep(3000);
    }
}
