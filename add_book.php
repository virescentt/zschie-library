<?php include './includes/header.inc.php' ?>
    
    <main style="margin: 20px 20px; ">
        <h1>Add A New Book</h1>
        <p>Fill in all required fields to add a new book in our library.</p>
        <div style="display: flex;">
        <section style="flex-grow: 1;" class="form-book-section">
            <form class="mb-4 needs-validation" id="idAddBook-form" method="POST" enctype="multipart/form-data" action="/service/add_book.services.php" novalidate>
                <fieldset style="display: flex; flex-direction: column; ">
                    <div class="mb-3">
                        <label class="form-label" for="idTitle">Title: </label>
                        <input style="width: 300px;" required class="form-control" placeholder="f.ex. Non-Violent Communication" name="title" id="idTitle" type="text">
                        <div class="invalid-feedback">
                            Please give a title.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="idAuthor">Author: </label>
                        <input style="width: 300px;" required class="form-control" placeholder="f.ex. Marshall Rosenberg" name="author" id="idAuthor" type="text">
                    </div>
                    <div class="mb-3">
                        <label for="idGenre">Genre: </label>
                        <select required name="genre" id="idGenre">
                            <option value="Romance">Romance</option>
                            <option value="Thriller">Thriller</option>
                            <option value="Crime">Crime</option>
                            <option value="Biography">Biography</option>
                            <option value="Dystopian">Dystopian</option>
                            <option value="Fantasy">Fantasy</option>
                            <option value="Science Fiction">Science Fiction</option>
                            <option value="Literaly Fiction">Literaly Fiction</option>
                            <option value="Classic">Classic</option>
                            <option value="Psychological Fiction">Psychological Fiction</option>
                        </select>
                        <label for="idPublishYear">Publish Year: </label>
                        <select required name="publish_year" id="idPublishYear">
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="idDescription" style="display: block">Description of the book</label>
                        <textarea rows="5" cols="50" name="description" id="idDescription" placeholder="F.ex.NVC is an empathetic communication process designed to resolve conflict, deepen relationships, and foster cooperation.">
                        </textarea>
                        <!-- <label class="form-label" style="display: block" for="idDescription">Description of the book: </label> -->
                    </div>
                    <div class="mb-3">
                        <label for="idCover" class="form-label">Upload a cover for the book: </label>
                        <input style="width: 400px;" class="form-control form-control-lg" accept="image/png, image/jpeg" name="cover" id="idCover" aria-describedby="coverHelp" type="file">
                        <div id="coverHelp" class="form-text">
                            Accepted extensions: .png .jpg 
                        </div>
                        <div class="invalid-feedback">
                            Only .jpg and .png files are allowed.
                        </div>
                    </div>
                </fieldset>
            </form>
        </section>
        <!-- <section style="width: 50%" class="preview-book-section">

        </section> -->
        </div>
        <button type="submit" form="idAddBook-form" class="btn btn-primary btn-lg btn-block" style=" font-size: 2em; width: 100%">Add a book</button>
    </main>
    <script type="module" src="./publishYearSelect.js"></script>
    <script type="module" src="./bsFormValidation.js"></script>
<?php include './includes/footer.inc.php' ?>
