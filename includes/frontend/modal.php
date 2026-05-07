<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Delete this book?</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this book? It cannot be rolled back.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <form action="../../service/delete_book.services.php"  method="post">
          <input type="number" name="id" id="id" value="<?= $id?>" hidden>
          <input type="text" name="isDeleting" id="isDeleting" value="true" hidden>
          <input type="text" name="message" id="message" value="Your book was successfuly deleted!" hidden>
          <button 
            
            type="submit" 
            class="btn btn-danger">
            Delete
          </button>
        </form>
        <!-- <a href="/service/delete_book.services.php?id=<?= $id ?>" -->
        <!-- type="button" class="btn btn-danger">Delete</a> -->
      </div>
    </div>
  </div>
</div>