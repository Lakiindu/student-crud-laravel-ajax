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
            </tr>
        </thead>

        <tbody id="studentTable">

        </tbody>

    </table>

</div>

<!-- AJAX CODE ADDED HERE -->
<script>

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$('#saveStudent').click(function () {

    let name = $('#name').val();
    let email = $('#email').val();
    let phone = $('#phone').val();

    $.ajax({

        url: "/students",

        type: "POST",

        data: {
            name: name,
            email: email,
            phone: phone
        },

        success: function (response) {

            alert(response.message);

            let student = response.student;

            $('#studentTable').append(`
                <tr>
                    <td>${student.name}</td>
                    <td>${student.email}</td>
                    <td>${student.phone}</td>
                </tr>
            `);

            $('#name').val('');
            $('#email').val('');
            $('#phone').val('');

        }

    });

});

</script>

</body>
</html>