<?php include '../includes/header.inc.php' ?>
    
     <?php
    $id = (int)($_GET["id"] ?? 0);
    if ($id <= 0) {
        die("Invalid ID");
    }

    $bookData = makeRequest($conn, "SELECT title, author, genre, publish_year, description, image_url FROM book WHERE id = $id"); 
    $book = $bookData[0] ?? null;

    if (!$book) {
        die("Book not found");
    }
    ?>
    
    <main style="margin: 20px 20px; ">
        <h1>Edit "<?= $book['title']?>" Book</h1>
        <p>Change needed fields and press the button below "Save changes" to apply made changes to this book.</p>
        <div style="display: flex;">
        <section style="flex-grow: 1;" class="form-book-section">
            <form class="mb-4 needs-validation" id="idEditBook-form" method="POST" enctype="multipart/form-data" action="../service/edit_book.services.php" novalidate>
                <fieldset style="display: flex; flex-direction: column; ">
                    <input type="hidden" name="book_id" value="<?= $id ?>">
                    <div class="mb-3">
                        <label class="form-label" for="idTitle">Title: </label>
                        <input value="<?= $book['title'] ?>" style="width: 300px;" required class="form-control" placeholder="f.ex. Non-Violent Communication" name="title" id="idTitle" type="text">
                        <div class="invalid-feedback">
                            Please give a title.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="idAuthor">Author: </label>
                        <input value="<?= $book['author'] ?>" style="width: 300px;" required class="form-control" placeholder="f.ex. Marshall Rosenberg" name="author" id="idAuthor" type="text">
                    </div>
                    <div class="mb-3">
                        <label for="idGenre">Genre: </label>
                        <select required name="genre" id="idGenre">
                            <?php
                            $genres = [
                                'Romance', 'Thriller', 'Crime', 'Biography', 
                                'Dystopian', 'Fantasy', 'Science Fiction', 
                                'Literary Fiction', 'Classic', 'Psychological Fiction'
                            ];

                            foreach ($genres as $genre) {
                                $selected = ($genre == $book['genre']) ? 'selected' : '';
                                echo "<option value=\"$genre\" $selected>$genre</option>"; 
                            }
                            ?>
                           
                        </select>
                        <label for="idPublishYear">Publish Year: </label>
                        <select data-selected="<?= $book['publish_year'] ?>" required name="publish_year" id="idPublishYear">
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="idDescription" style="display: block">Description of the book</label>
                        <textarea rows="5" cols="50" name="description" id="idDescription" placeholder="F.ex.NVC is an empathetic communication process designed to resolve conflict, deepen relationships, and foster cooperation."><?= htmlspecialchars(trim($book['description'])) ?></textarea>
                        <!-- <label class="form-label" style="display: block" for="idDescription">Description of the book: </label> -->
                    </div>
                    
                        
                        <div class="mb-3">
                            <label for="idCover" class="form-label">Upload a new cover for the book <b>(leave empty to keep current)</b>: </label>
                            <input value="<?= $book['image_url'] ?>" style="width: 400px;" class="form-control form-control-lg" accept="image/png, image/jpeg" name="cover" id="idCover" aria-describedby="coverHelp" type="file">
                            <div id="coverHelp" class="form-text">
                                Accepted extensions: .png .jpg 
                            </div>
                            <div class="invalid-feedback">
                                Only .jpg and .png files are allowed.
                            </div>
                        </div>
                        <!-- Current Image Preview -->
                        <?php if (!empty($book['image_url'])): ?>
                        <div class="mb-3">
                            <!-- <label class="form-label">Current Cover:</label> -->
                            <div>
                                <img src="<?= $FULL_PATH?><?= htmlspecialchars($book['image_url']) ?>" 
                                    alt="Current cover" style="max-width: 200px; max-height: 200px;">
                                <div class="form-text">Current image: <?= basename($book['image_url']) ?></div>
                            </div>
                        </div>
                        <?php endif; ?>

                </fieldset>
            </form>
        </section>
        <!-- <section style="width: 50%" class="preview-book-section">

        </section> -->
        </div>
        <div>
            <button type="submit" form="idEditBook-form" class="btn btn-primary btn-lg btn-block" style=" font-size: 2em; width: 50%">Save changes</button>
            <a href="book.php?id=<?= $id ?>" class="btn btn-secondary btn-lg" 
            style="flex: 1; font-size: 2em; text-align: center; text-decoration: none;">
            Cancel </a>
        </div>
    </main>

<?php include '../includes/footer.inc.php' ?>
