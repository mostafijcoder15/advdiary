// case
$(document).on('click', '#delete', function(e) {
    e.preventDefault();
    var link = $(this).attr("href");
       console.log(link);
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to Delete it",
        icon: 'success',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = link
            Swal.fire(
                'Deleted!',
                'Your Data has been deleted.',
                'success'
            )
        }
    })
});

// salishkari
$(document).on('click', '#userdelete', function(e) {
    e.preventDefault();
    var link = $(this).attr("href");
       console.log(link);
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to Delete it",
        icon: 'success',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = link
            Swal.fire(
                'Deleted!',
                'Your Data has been deleted.',
                'success'
            )
        }
    })
});

// secretary
$(document).on('click', '#secretarydelete', function(e) {
    e.preventDefault();
    var link = $(this).attr("href");
       console.log(link);
    Swal.fire({
        title: 'Are you sure?',
        text: "You want to Delete it",
        icon: 'success',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = link
            Swal.fire(
                'Deleted!',
                'Your Data has been deleted.',
                'success'
            )
        }
    })
});