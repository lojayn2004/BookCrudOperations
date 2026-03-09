function confirmDelete(bookId, bookTitle) {
    Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete "${bookTitle}". This action cannot be undone!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
           
            window.location.href = `delete.php?id=${bookId}`;
        }
    });
    return false;
}
 






const urlParams = new URLSearchParams(window.location.search);
const deleteStatus = urlParams.get('delete');

if (deleteStatus === 'success') {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Book deleted successfully',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
       
        window.history.replaceState({}, document.title, 'index.php');
} else if (deleteStatus === 'error') {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Failed to delete book',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
       
        window.history.replaceState({}, document.title, 'index.php');
    }