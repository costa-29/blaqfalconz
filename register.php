<?php
include 'db.php';

// Optional: Only allow logged-in admins to create new admin accounts
// if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$message = "";

if (isset($_POST['register'])) {
    $user = mysqli_real_escape_string($conn, $_POST['user']);
    $pass = $_POST['pass'];
    $confirm_pass = $_POST['confirm_pass'];

    if ($pass !== $confirm_pass) {
        $message = "Passwords do not match.";
    } else {
        // Check if username already exists
        $check = mysqli_query($conn, "SELECT * FROM admins WHERE username='$user'");
        if (mysqli_num_rows($check) > 0) {
            $message = "Username already taken.";
        } else {
            // Hash password and insert
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            $sql = "INSERT INTO admins (username, password) VALUES ('$user', '$hashed_pass')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "Admin registered successfully! <a href='login.php' class='underline'>Login here</a>";
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Register Admin | The Blaq Falconz</title>
</head>
<body class="bg-gray-900 flex items-center justify-center min-h-screen p-4">

    <div class="bg-gray-800 p-8 rounded-3xl shadow-2xl w-full max-w-md border border-gray-700">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-black text-orange-500 italic tracking-tighter">BLAQ FALCONZ</h1>
            <p class="text-gray-400 mt-2">Create a new admin account</p>
        </div>

        <?php if($message): ?>
            <div class="bg-orange-500/10 border border-orange-500 text-orange-500 p-3 rounded-xl mb-6 text-sm text-center">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="space-y-5">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Username</label>
                <input type="text" name="user" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl p-3 text-white focus:border-orange-500 outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Password</label>
                <input type="password" name="pass" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl p-3 text-white focus:border-orange-500 outline-none transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase mb-2 ml-1">Confirm Password</label>
                <input type="password" name="confirm_pass" required
                       class="w-full bg-gray-900 border border-gray-700 rounded-xl p-3 text-white focus:border-orange-500 outline-none transition">
            </div>

            <button name="register" type="submit"
                    class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-4 rounded-xl shadow-lg transition transform hover:scale-[1.02]">
                Create Admin Account
            </button>
        </form>

        <div class="mt-8 text-center border-t border-gray-700 pt-6">
            <p class="text-gray-500 text-sm">Already have an account?</p>
            <a href="login.php" class="text-orange-500 font-bold hover:text-orange-400 transition">Back to Login</a>
        </div>
    </div>

</body>
</html>