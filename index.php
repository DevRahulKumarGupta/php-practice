<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_id'])) {
        $id = $_POST['update_id'];
        $conn->query("UPDATE students SET 
            name='{$_POST['name']}', 
            phone='{$_POST['phone']}', 
            address='{$_POST['address']}', 
            roll_no='{$_POST['roll_no']}', 
            semester='{$_POST['semester']}', 
            course='{$_POST['course']}'
            WHERE id=$id");
    } else {
        $conn->query("INSERT INTO students (name, phone, address, roll_no, semester, course) 
            VALUES ('{$_POST['name']}','{$_POST['phone']}','{$_POST['address']}','{$_POST['roll_no']}','{$_POST['semester']}','{$_POST['course']}')");
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: index.php");
    exit;
}

$searchQuery = "";
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $conn->real_escape_string($_GET['search']);
    $searchQuery = "WHERE name LIKE '%$search%' OR roll_no LIKE '%$search%' OR course LIKE '%$search%'";
}

$result = $conn->query("SELECT * FROM students $searchQuery ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Info Management</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

<div class="max-w-6xl mx-auto">

<h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Student Info Management</h1>

<form method="get" class="mb-4 flex justify-end">
    <input type="text" name="search" placeholder="Search by Name / Roll / Course" value="<?php echo $_GET['search'] ?? '' ?>" 
           class="p-2 border border-gray-300 rounded-l-md w-full max-w-xs">
    <button type="submit" class="bg-blue-600 text-white px-4 rounded-r-md hover:bg-blue-700">Search</button>
</form>

<form method="post" class="bg-white p-4 rounded-lg shadow-md mb-6 grid grid-cols-1 md:grid-cols-7 gap-3 items-end">
    <input type="text" name="name" placeholder="Name" required class="p-2 border rounded">
    <input type="text" name="phone" placeholder="Phone" class="p-2 border rounded">
    <input type="text" name="address" placeholder="Address" class="p-2 border rounded">
    <input type="text" name="roll_no" placeholder="Roll No" required class="p-2 border rounded">
    <input type="text" name="semester" placeholder="Semester" class="p-2 border rounded">
    <input type="text" name="course" placeholder="Course" class="p-2 border rounded">
    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Add</button>
</form>

<div class="overflow-x-auto">
<table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
    <thead class="bg-indigo-600 text-white">
        <tr>
            <th class="px-4 py-2">ID</th>
            <th class="px-4 py-2">Name</th>
            <th class="px-4 py-2">Phone</th>
            <th class="px-4 py-2">Address</th>
            <th class="px-4 py-2">Roll No</th>
            <th class="px-4 py-2">Semester</th>
            <th class="px-4 py-2">Course</th>
            <th class="px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr class="border-b hover:bg-gray-50">
            <form method="post" class="flex flex-wrap md:flex-nowrap">
                <td class="px-2 py-1"><?php echo $row['id']; ?></td>
                <td class="px-2 py-1"><input type="text" name="name" value="<?php echo $row['name']; ?>" class="p-1 border rounded w-full"></td>
                <td class="px-2 py-1"><input type="text" name="phone" value="<?php echo $row['phone']; ?>" class="p-1 border rounded w-full"></td>
                <td class="px-2 py-1"><input type="text" name="address" value="<?php echo $row['address']; ?>" class="p-1 border rounded w-full"></td>
                <td class="px-2 py-1"><input type="text" name="roll_no" value="<?php echo $row['roll_no']; ?>" class="p-1 border rounded w-full"></td>
                <td class="px-2 py-1"><input type="text" name="semester" value="<?php echo $row['semester']; ?>" class="p-1 border rounded w-full"></td>
                <td class="px-2 py-1"><input type="text" name="course" value="<?php echo $row['course']; ?>" class="p-1 border rounded w-full"></td>
                <td class="px-2 py-1 flex gap-1">
                    <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">Update</button>
                    <a href="index.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')"
                       class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</a>
                </td>
            </form>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</div>

</div>

</body>
</html>
