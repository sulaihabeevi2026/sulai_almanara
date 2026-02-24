<?php $this->load->view('includes/header');?>
  <?php $this->load->view('includes/sidebar');?>

  <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <h4 class="fw-bold py-3 mb-4" >
                      
              </h4>

              <!-- Basic Layout & Basic with Icons -->
              <div class="row">
                <!-- Basic Layout -->
                <div class="col-xxl">
                 
                  <div class="card mb-4">
                     
                    <div class="card-header d-flex align-items-center justify-content-between">
                     
                    <h5 class="mb-0">Add Details</h5>
                      
                      <small class="text-muted float-end"></small>
                    </div>
                    <div class="card-body">
                       <!---session msg for adding staff-->
                       <?php if ($this->session->flashdata('error')): ?>
                       <div class="alert alert-danger"  style="text-align:center;">
                       <?= $this->session->flashdata('error'); ?>
                       </div>
                       <?php endif; ?>
                       
                       
                          <!---session msg for adding staff-->

                      
                      <form  method="post" action="<?php echo site_url('Report/save'); ?>"  enctype="multipart/form-data">
                        
                          <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Current Date</label>
                          <div class="col-sm-10">
                            <input type="date" name="currentdate" class="form-control" id="currentdate" placeholder="currentdate"  value="<?php echo date("Y-m-d"); ?>" required />
                          </div>
                        </div>
                          
                      

                       <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Owner Id</label>
                          <div class="col-sm-10">
                            <input type="number" name="ownerid" class="form-control" id="ownerid" placeholder="OwnerId"   required />
                          </div>
                        </div>

                       

                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Owner Name</label>
                          <div class="col-sm-10">
                            <input type="text" name="name" class="form-control" id="ownername" placeholder="Name"   required />
                          </div>
                        </div>
                       
                        
                       
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-phone">Phone No</label>
                          <div class="col-sm-10">
                            <input
                              type="tel"
                              id="phone"
                              name="phone"
                              class="form-control phone-mask"
                              placeholder="658 799 8941"
                              aria-label="658 799 8941"
                              pattern="[0-9]{10}"
                              title="Please enter a 10-digit phone number"
                               maxlength="10"

                              aria-describedby="basic-default-phone"
                              required
                            />
                           
                          </div>
                        </div>

                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Animal BaCode</label>
                          <div class="col-sm-10">
                            <input type="text" name="animalcode" class="form-control" id="animalcode" placeholder="Animal Barcode"   required />
                          </div>
                        </div>
                        
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Date/Time</label>
                          <div class="col-sm-10">
                            <input type="text" name="date" class="form-control" id="date" placeholder="Date"   required />
                          </div>
                        </div>
                       
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Animal Name</label>
                          <div class="col-sm-10">
                            <input type="text" name="animalname" class="form-control" id="animalname" placeholder="Animal Name"   required />
                          </div>
                        </div>
                       
                        <div class="row mb-3">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Choose File</label>
                          <div class="col-sm-10">
                            <input type="file" name="imgfile" class="form-control" id="imgfile" placeholder="Choose File"   required />
                          </div>
                        </div>


 
                         
                        <div class="row justify-content-end">
                          <div class="col-sm-10">
                            
                          <button type="submit" class="btn btn-primary">Submit</button>
                         
                        </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>


                <!----modal--->
                 <!-- ✅ Success Modal for Units -->
<?php if ($this->session->flashdata('success')): ?>
  <div class="modal fade" id="SuccessModal" tabindex="-1" aria-labelledby="SuccessModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="SuccessModalLabel">Success</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body d-flex justify-content-center align-items-center gap-2 text-success">
          <!-- Tick icon -->
          <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="green" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 11.03a.75.75 0 0 0 1.07 0l3.992-3.993a.75.75 0 1 0-1.06-1.06L7.5 9.44 5.525 7.465a.75.75 0 1 0-1.06 1.06l2.505 2.505z"/>
          </svg>

          <span style="color: green;"> <?= $this->session->flashdata('success'); ?></span>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
        </div>

      </div>
    </div>
  </div>

  <!--  Script to show the modal when page loads -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      var SuccessModal = new bootstrap.Modal(document.getElementById('SuccessModal'));
      SuccessModal.show();
    });
  </script>
<?php endif; ?>


<script>
document.getElementById("imgfile").addEventListener("change", function () {
    let fileName = this.files[0].name;

    // extension remove
    fileName = fileName.substring(0, fileName.lastIndexOf('.'));

    // split by underscore
    let parts = fileName.split("_");

    if (parts.length >= 6) {
        document.getElementById("ownerid").value     = parts[0];
        document.getElementById("ownername").value   = parts[1];
        document.getElementById("phone").value       = parts[2];
        document.getElementById("animalcode").value  = parts[3];
        document.getElementById("date").value        = parts[4];
        document.getElementById("animalname").value  = parts[5];
    } else {
        alert("Invalid file name format");
    }
});
</script>


        

            <!-- / Content -->
 <?php $this->load->view('includes/footer');?>