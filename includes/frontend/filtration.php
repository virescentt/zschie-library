<?php 
    require_once 'includes/dbh.inc.php';

    $authorsSelected = $_GET['author'] ?? [];
    $yearsSelected   = $_GET['year'] ?? [];
    $genresSelected  = $_GET['genre'] ?? [];


    $queryAuthors = "SELECT DISTINCT author FROM book ORDER BY author"; 
    $authors = makeRequest($conn, $queryAuthors);
    $queryYears = ("SELECT DISTINCT publish_year FROM book ORDER BY publish_year DESC"); 
    $years = makeRequest($conn, $queryYears);
    $queryGenres = "SELECT DISTINCT genre FROM book ORDER BY genre";
    $genres = makeRequest($conn, $queryGenres);

   // --- 3. СБОРКА SQL ---
    $where = [];
    $params = [];
    $paramIndex = 1;

    // author
    if ($authorsSelected) {
        $placeholders = [];
        foreach ($authorsSelected as $val) {
            $placeholders[] = '$' . $paramIndex++;
            $params[] = $val;
        }
        $where[] = "author IN (" . implode(',', $placeholders) . ")";
    }

    // year
    if ($yearsSelected) {
        $placeholders = [];
        foreach ($yearsSelected as $val) {
            $placeholders[] = '$' . $paramIndex++;
            $params[] = $val;
        }
        $where[] = "publish_year IN (" . implode(',', $placeholders) . ")";
    }

    // genre
    if ($genresSelected) {
        $placeholders = [];
        foreach ($genresSelected as $val) {
            $placeholders[] = '$' . $paramIndex++;
            $params[] = $val;
        }
        $where[] = "genre IN (" . implode(',', $placeholders) . ")";
    }

    // --- 4. ФИНАЛЬНЫЙ SQL ---
    $sql = "SELECT * FROM book";

    if ($where) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }

    // --- 5. ВЫПОЛНЕНИЕ ---
    $books = makeRequest($conn, $sql, $params);

?>
<div class="filters-container">
   <form id="filter-form" method="GET">

    <h3>Authors</h3>
        <?php foreach ($authors as $a): ?>
            <label>
                <input type="checkbox" name="author[]" value="<?= $a['author'] ?>" <?= in_array($a['author'], $authorsSelected) ? 'checked' : '' ?>>
                <?= $a['author'] ?>
            </label><br>
        <?php endforeach; ?>

        <h3>Year</h3>
        <?php foreach ($years as $y): ?>
            <label><input type="checkbox" name="year[]" value="<?= $y['publish_year'] ?>" <?= in_array($y['publish_year'], $yearsSelected) ? 'checked' : '' ?>>
                <?= $y['publish_year'] ?>
            </label><br>
        <?php endforeach; ?>

        <h3>Genre</h3>
        <?php foreach ($genres as $g): ?>
            <label><input type="checkbox" name="genre[]" value="<?= $g['genre'] ?>" <?= in_array($g['genre'], $genresSelected) ? 'checked' : '' ?>>
                <?= $g['genre'] ?>
            </label><br>
        <?php endforeach; ?>

        <button style="width: 100%; margin-top: 20px;" class="btn btn-primary" type="submit">Apply Filter</button>
    </form>
    <?php include 'carousel_filtered.php'?>

    <?php
   

    ?>
</div>