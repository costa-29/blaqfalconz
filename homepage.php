<?php 
include 'db.php';

// Security Check
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

$update_mode = false;
$id = 0;
$title = $price = $rel_date = "";

// --- DELETE LOGIC ---
if (isset($_GET['delete'])) {
    $del_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM songs WHERE id=$del_id");
    header("Location: admin.php");
}

// --- FETCH DATA FOR EDIT MODE ---
if (isset($_GET['edit'])) {
    $update_mode = true;
    $id = intval($_GET['edit']);
    $edit_res = mysqli_query($conn, "SELECT * FROM songs WHERE id=$id");
    $data = mysqli_fetch_assoc($edit_res);
    $title = $data['title'];
    $price = $data['price'];
    $rel_date = $data['release_date'];
}

// --- SAVE / UPDATE LOGIC ---
if (isset($_POST['save_song'])) {
    $song_id = intval($_POST['song_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = intval($_POST['price']);
    $rel_date = $_POST['release_date'];

    if ($song_id == 0) { 
        // INSERT NEW SONG
        $img = time() . "_" . $_FILES['cover']['name'];
        $mp3 = time() . "_" . $_FILES['song']['name'];
        move_uploaded_file($_FILES['cover']['tmp_name'], "uploads/" . $img);
        move_uploaded_file($_FILES['song']['tmp_name'], "uploads/" . $mp3);

        $query = "INSERT INTO songs (title, price, audio_file, cover_image, release_date) 
                  VALUES ('$title', '$price', '$mp3', '$img', '$rel_date')";
    } else {
        // UPDATE EXISTING SONG
        $query = "UPDATE songs SET title='$title', price='$price', release_date='$rel_date' WHERE id=$song_id";
        
        // Update image only if a new one is selected
        if (!empty($_FILES['cover']['name'])) {
            $img = time() . "_" . $_FILES['cover']['name'];
            move_uploaded_file($_FILES['cover']['tmp_name'], "uploads/" . $img);
            mysqli_query($conn, "UPDATE songs SET cover_image='$img' WHERE id=$song_id");
        }
    }
    
    mysqli_query($conn, $query);
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Management | The Blaq Falconz</title>
</head>
<body class="bg-gray-100 p-4 md:p-10">
    <div class="max-w-6xl mx-auto">
        <div class="bg-white p-6 rounded-xl shadow-sm mb-8 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-orange-600">Song Management</h1>
            <a href="logout.php" class="text-red-500 font-bold uppercase text-sm">Logout</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-md h-fit border-t-4 border-orange-500">
                <h2 class="text-xl font-bold mb-6"><?php echo $update_mode ? "Edit Details" : "Upload New Song"; ?></h2>
                <form action="admin.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="song_id" value="<?php echo $id; ?>">
                    
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Song Title</label>
                        <input type="text" name="title" value="<?php echo $title; ?>" class="w-full p-2 border rounded focus:ring-2 focus:ring-orange-500 outline-none" required>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Price (TZS)</label>
                        <input type="number" name="price" value="<?php echo $price; ?>" class="w-full p-2 border rounded focus:ring-2 focus:ring-orange-500 outline-none" required>
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Release Date</label>
                        <input type="date" name="release_date" value="<?php echo $rel_date; ?>" class="w-full p-2 border rounded focus:ring-2 focus:ring-orange-500 outline-none" required>
                    </div>

                    <?php if (!$update_mode): ?>
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Cover Art</label>
                        <input type="file" name="cover" class="block w-full text-sm mt-1" required>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Audio (MP3)</label>
                        <input type="file" name="song" class="block w-full text-sm mt-1" required>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-400 uppercase">Video (MP4)</label>
                        <input type="file" name="song" class="block w-full text-sm mt-1" required>
                    </div>
                    <?php else: ?>
                    <div class="p-3 bg-blue-50 text-blue-600 text-xs rounded">Note: To change files, please delete and re-upload the song.</div>
                    <?php endif; ?>

                    <button name="save_song" class="w-full bg-orange-600 text-white py-3 rounded-lg font-bold hover:bg-orange-700 shadow-lg transition">
                        <?php echo $update_mode ? "Update Song Info" : "Upload to Store"; ?>
                    </button>
                    <?php if($update_mode): ?>
                        <a href="admin.php" class="block text-center text-sm text-gray-400 mt-2">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b text-gray-400 text-xs uppercase">
                            <th class="pb-3">Title</th>
                            <th class="pb-3">Price</th>
                            <th class="pb-3">Release Date</th>
                            <th class="pb-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php
                        $res = mysqli_query($conn, "SELECT * FROM songs ORDER BY id DESC");
                        while($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td class="py-4 font-bold text-gray-700"><?php echo $row['title']; ?></td>
                            <td class="py-4 text-orange-600 font-mono italic"><?php echo number_format($row['price']); ?>/-</td>
                            <td class="py-4 text-sm"><?php echo $row['release_date']; ?></td>
                            <td class="py-4 space-x-3">
                                <a href="?edit=<?php echo $row['id']; ?>" class="text-blue-500 font-bold text-xs uppercase hover:underline">Edit</a>
                                <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this song?')" class="text-red-400 font-bold text-xs uppercase hover:underline">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>