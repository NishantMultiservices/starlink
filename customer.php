<?php
  include("inc/header.php");
  include("inc/sidebar.php");
?>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Customer List</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">

                        <form method="POST">

                            <div class="form-group mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="form-group mb-3">
                                <label>Date of Birth</label>
                                <input type="date" name="dob" id="dob" class="form-control" required>
                            </div>

                            <div class="form-group mb-3">
                                <label>Age</label>
                                <input type="text" id="age" class="form-control" readonly>
                            </div>

                            <div class="form-group mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="form-group mb-3">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control">
                            </div>

                            <div class="form-group mb-3">
                                <label>Address</label>
                                <textarea name="address" class="form-control"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Save Customer</button>

                            </form>
            
                        </div>
                        <!-- /.card-body -->
                    </div>
                        <!-- /.card -->
                </div> 
                <!-- /.col -->
            </div>
                <!-- /.row -->
        <div>
    <!-- /.container-fluid -->
    </section>



    
<script>
document.getElementById("dob").addEventListener("change", function () {
    let dob = new Date(this.value);
    let today = new Date();

    let age = today.getFullYear() - dob.getFullYear();
    let m = today.getMonth() - dob.getMonth();

    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
        age--;
    }

    document.getElementById("age").value = age;
});
</script>

<?php include("inc/footer.php"); ?>