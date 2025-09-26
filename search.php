<?php

session_start(); // Start the session

// Check if the user is logged in
if (!isset($_SESSION['username'])) {

    // If not logged in, redirect to login page
    header("Location: Login.php");
    exit();
}


// Include the connection file
include 'connection.php';

// Initialize search parameters
$searchTitle = isset($_POST['book_title']) ? $_POST['book_title'] : '';
$searchAuthor = isset($_POST['author']) ? $_POST['author'] : '';
$searchCategory = isset($_POST['category']) ? $_POST['category'] : '';

// Fetch categories for the dropdown
$categories = [];
$categoryQuery = "SELECT Category_ID, CategoryDescription FROM Category";
$result = $conn->query($categoryQuery);
if ($result) {
    $categories = $result->fetch_all(MYSQLI_ASSOC);
}

// Build the query for searching books
$sql = "SELECT b.ISBN, b.BookTitle, b.Author, b.Year, c.CategoryDescription
        FROM Books b
        LEFT JOIN Category c ON b.Category_ID = c.Category_ID
        WHERE 1=1";  // Always include the base condition (1=1) for easier appending of additional conditions

// Add conditions if the user has entered search parameters
if ($searchTitle) {
    $sql .= " AND b.BookTitle LIKE '%" . $conn->real_escape_string($searchTitle) . "%'";  // Partial search on book title
}
if ($searchAuthor) {
    $sql .= " AND b.Author LIKE '%" . $conn->real_escape_string($searchAuthor) . "%'";  // Partial search on author
}
if ($searchCategory) {
    $sql .= " AND b.Category_ID = " . (int)$searchCategory; // Search by category ID
}

// Execute the query and fetch the results
$books = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $conn->query($sql);
    if ($result) {
        $books = $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books</title>
</head>
<header>
    <h1>Library Search</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
</header>

    <h1>Search for Books</h1>

    <!-- Search Form -->
    <form method="POST">
        <label for="book_title">Book Title:</label>
        <input type="text" name="book_title" id="book_title" value="<?php echo htmlspecialchars($searchTitle); ?>" placeholder="Search by title"><br><br>

        <label for="author">Author:</label>
        <input type="text" name="author" id="author" value="<?php echo htmlspecialchars($searchAuthor); ?>" placeholder="Search by author"><br><br>

        <label for="category">Category:</label>
        <select name="category" id="category">
            <option value="">--Select Category--</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo $category['Category_ID']; ?>" <?php echo ($searchCategory == $category['Category_ID']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($category['CategoryDescription']); ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <input type="submit" value="Search">
    </form>

    <div class="container">
            <!-- Allow user to navigate back to the search page after reserving -->
            <button class="returnBTN" onclick="window.location.href='Home2.php'">Return</button>
    </div>

    <!-- Display Search Results -->
    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php if (!empty($books)): ?>
            <h2>Search Results</h2>
            <table border="1">
                <tr><th>ISBN</th><th>Title</th><th>Author</th><th>Year</th><th>Category</th></tr>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['ISBN']); ?></td>
                        <td><?php echo htmlspecialchars($book['BookTitle']); ?></td>
                        <td><?php echo htmlspecialchars($book['Author']); ?></td>
                        <td><?php echo htmlspecialchars($book['Year']); ?></td>
                        <td><?php echo htmlspecialchars($book['CategoryDescription']); ?></td>
                        <td>
                            <!-- Reserve button for each book -->
                            <form method="POST" action="reserve.php">
                                <input type="hidden" name="isbn" value="<?php echo $book['ISBN']; ?>">
                                <input type="hidden" name="username" value="<?php echo $_SESSION['username']; ?>">
                                <input type="submit" value="Reserve">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No books found matching your criteria.</p>
        <?php endif; ?>
    <?php endif; ?>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>