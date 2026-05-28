<!DOCTYPE html>
<html>

<head>
    <title>Student CRUD AJAX</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4">Student Management System</h2>

    <!-- FORM -->
    <div class="card p-3 mb-4">

        <input type="text" id="name" class="form-control mb-2" placeholder="Name">

        <input type="email" id="email" class="form-control mb-2" placeholder="Email">

        <input type="text" id="phone" class="form-control mb-2" placeholder="Phone">

        <button class="btn btn-primary" id="saveStudent">
            Save Student
        </button>

    </div>

    <!-- TABLE -->
    <table class="table table-bordered">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="studentTable">

        </tbody>

    </table>

</div>

<script>

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

//Fetch students from database
function fetchStudents()
{
    $.ajax({
        url: "/fetch-students",
        type: "GET",

        success: function(response)
        {
            $('#studentTable').html('');  //clear table before add new data

            $.each(response.students, function(key, student){   //loops through ALL students.

                //Add Rows to table
                $('#studentTable').append(`
    <tr>
        <td>${student.name}</td>
        <td>${student.email}</td>
        <td>${student.phone}</td>

        <td>

    <button value="${student.id}" class="btn btn-success btn-sm editBtn">
        Edit
    </button>

    <button value="${student.id}" class="btn btn-danger btn-sm deleteBtn">
        Delete
    </button>

</td>
    </tr>
`);

            });
        }
    });
}
 
// Save Student (your existing code)
$('#saveStudent').click(function () {

    // Get values from input fields
    let name = $('#name').val();
    let email = $('#email').val();
    let phone = $('#phone').val();

    //AJAX request to save student data
    $.ajax({

        url: "/students",
        type: "POST",

        data: {
            name: name,
            email: email,
            phone: phone
        },

        success: function (response) {

            //show success message
            alert(response.message);

            // refresh table using fetch function
            fetchStudents();

            $('#name').val('');
            $('#email').val('');
            $('#phone').val('');
        }

    });

});

// IMPORTANT: load students when page opens
fetchStudents();

// Edit Student
$(document).on('click', '.editBtn', function () {

    let student_id = $(this).val();

    $.ajax({
        url: "/edit-student/" + student_id,
        type: "GET",

        success: function(response)
        {
            $('#student_id').val(response.student.id);
            $('#edit_name').val(response.student.name);
            $('#edit_email').val(response.student.email);
            $('#edit_phone').val(response.student.phone);

            $('#editStudentModal').modal('show');
        }
    });

});

// Update Student
$(document).on('click', '.updateStudent', function () {

    let student_id = $('#student_id').val();

    let data = {
        name: $('#edit_name').val(),
        email: $('#edit_email').val(),
        phone: $('#edit_phone').val()
    };

    $.ajax({
        url: "/update-student/" + student_id,
        type: "PUT",
        data: data,

        success: function(response)
        {
            alert(response.message);

            fetchStudents();

            $('#editStudentModal').modal('hide');
        }
    });

});

// Delete Student
$(document).on('click', '.deleteBtn', function () {

    let student_id = $(this).val();

    if(confirm("Are you sure you want to delete this student?"))
    {
        $.ajax({
            url: "/delete-student/" + student_id,
            type: "DELETE",

            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },

            success: function(response)
            {
                alert(response.message);

                fetchStudents();
            }
        });
    }

});


</script>

<!-- Edit Modal -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="modal fade" id="editStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Edit Student</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="student_id">

                <input type="text" id="edit_name" class="form-control mb-2" placeholder="Name">

                <input type="email" id="edit_email" class="form-control mb-2" placeholder="Email">

                <input type="text" id="edit_phone" class="form-control mb-2" placeholder="Phone">

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-primary updateStudent">
                    Update
                </button>
            </div>

        </div>
    </div>
</div>

</body>
</html>