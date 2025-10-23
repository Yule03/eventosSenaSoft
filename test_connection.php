<?php
// Test database connection
require_once 'config/database.php';

echo "<h1>Testing XAMPP Configuration</h1>";

// Test PHP
echo "<h2>✓ PHP is working!</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Test Database Connection
try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<h2>✓ Database connection successful!</h2>";
        
        // Test query
        $query = "SELECT COUNT(*) as total FROM eventos";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>Total events in database: " . $result['total'] . "</p>";
        
        // Get admin user
        $query = "SELECT nombre, email FROM usuarios WHERE rol='admin' LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<h2>✓ Admin user found!</h2>";
        echo "<p>Name: " . $admin['nombre'] . "</p>";
        echo "<p>Email: " . $admin['email'] . "</p>";
        
        echo "<hr>";
        echo "<h2>Configuration Details:</h2>";
        echo "<ul>";
        echo "<li>Database Host: " . DB_HOST . "</li>";
        echo "<li>Database Name: " . DB_NAME . "</li>";
        echo "<li>Database User: " . DB_USER . "</li>";
        echo "</ul>";
        
        echo "<hr>";
        echo "<h2>Next Steps:</h2>";
        echo "<ol>";
        echo "<li>Access the main site: <a href='index.php'>http://localhost/proyecto/</a></li>";
        echo "<li>Login as admin: <a href='login.php'>http://localhost/proyecto/login.php</a>";
        echo "<ul>";
        echo "<li>Email: admin@eventos.com</li>";
        echo "<li>Password: admin123</li>";
        echo "</ul>";
        echo "</li>";
        echo "<li>Access admin dashboard: <a href='admin/dashboard.php'>http://localhost/proyecto/admin/dashboard.php</a></li>";
        echo "</ol>";
        
    } else {
        echo "<h2>✗ Database connection failed!</h2>";
    }
} catch (Exception $e) {
    echo "<h2>✗ Error connecting to database:</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3>System is ready to use! 🎉</h3>";
?>
