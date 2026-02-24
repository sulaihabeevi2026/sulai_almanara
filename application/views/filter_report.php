

<?php $this->load->view('includes/header');?>
  <?php $this->load->view('includes/sidebar');?>
  
<style>
  .form-flex {
  display: flex;
  gap: 50px;
  flex-wrap: wrap;
}


  </style>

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
                     
                    <h5 class="mb-0">Filter Report</h5>
                      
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

                      
                      <form  method="post" action="<?php echo site_url('Filter/filter'); ?>"  enctype="multipart/form-data">
                
                       
<div class="form-flex">
  <div class="form-item">
    <input
      type="tel"
      id="phone"
      name="phone"
      class="form-control phone-mask"
      placeholder="Search number"
      aria-label="658 799 8941"
      pattern="[0-9]{10}"
      title="Please enter a 10-digit phone number"
      maxlength="10"
     autocomplete="off"
      required
    />
  </div>

  <div class="form-item">
    <input
      type="text"
      name="name"
      class="form-control"
      id="name"
      placeholder="Name"
      
      readonly
    />
  </div>

<table id="recordsTable" class="table table-bordered" style="display:none;">
  <thead>
    <tr>
      <th>S.No</th>
      <th>Date</th>
      <th>File</th>
      <th>Action</th>
    </tr>
  </thead>
<tbody>
    <!-- rows will be injected here -->
  </tbody>
</table> </div>
                       
                         
                        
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
$(function () {

  // Initially hide the table
  $("#recordsTable").hide();

  // Autocomplete for phone
  $("#phone").autocomplete({
    minLength: 3,
    source: function (req, res) {
      $.ajax({
        url: "<?= base_url('Report/search_phone') ?>",
        type: "POST",
        dataType: "json",
        data: { phone: req.term },
        success: function (data) {
          // Map data to label/value for autocomplete
          res($.map(data, function(item) {
            return {
              label: item.phone + " - " + item.ownername,
              value: item.phone,
              ownername: item.ownername
            };
          }));
        },
        error: function(xhr, status, error) {
          console.error("Autocomplete AJAX error:", error);
        }
      });
    },
    select: function (event, ui) {
      // Set phone & name inputs
      $("#phone").val(ui.item.value);
      $("#name").val(ui.item.ownername);

      // Show the table
      $("#recordsTable").show();

      // Load table rows for this phone
      loadRecords(ui.item.value);

      return false; // prevent default autocomplete behavior
    }
  });

  // Optional: hide table if phone input is cleared
  $("#phone").on('input', function() {
    if ($(this).val() === "") {
      $("#recordsTable").hide();
      $("#recordsTable tbody").html("");
      $("#name").val("");
    }
  });

  // Function to load table rows
  function loadRecords(phone) {
    $.ajax({
      url: "<?= base_url('Report/get_records') ?>",
      type: "POST",
      dataType: "json",
      data: { phone: phone },
      success: function (data) {
        let tbody = "";

        if (data.length > 0) {
          $.each(data, function(i, item) {
            tbody += `<tr>
              <td>${i+1}</td>
              <td>${item.date}</td>
              <td>${item.imagefile}</td>
              <td><a href="<?= base_url('uploads/')?>${item.imagefile}" target="_blank" class="btn btn-primary btn-sm">View File</a></td>
             </tr>`;
          });
        } else {
          tbody = `<tr><td colspan="3" class="text-center">No records found</td></tr>`;
        }

        $("#recordsTable tbody").html(tbody);
      },
      error: function(xhr, status, error) {
        console.error("loadRecords AJAX error:", error);
      }
    });
  }

});
</script>




        

            <!-- / Content -->
 <?php $this->load->view('includes/footer');?>