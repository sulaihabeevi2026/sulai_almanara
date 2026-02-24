<?php $this->load->view('includes/header'); ?>
<?php $this->load->view('includes/sidebar'); ?>

<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

        <h4 class="fw-bold py-3 mb-4">
            <!-- Session flash message -->
            <?php if($this->session->flashdata('success')): ?>
                <p style="color:green; font-weight:normal;">
                    <?= $this->session->flashdata('success'); ?>
                </p>
            <?php endif; ?>
            <?php if($this->session->flashdata('error')): ?>
                <p style="color:red; font-weight:normal;">
                    <?= $this->session->flashdata('error'); ?>
                </p>
            <?php endif; ?>
        </h4>

        <div class="row">
            <div class="col-xxl">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Edit Report Details</h5>
                        <small class="text-muted float-end"></small>
                    </div>

                    <div class="card-body">
                        <form method="post" action="<?= site_url('Report/update/'.$report->id) ?>" enctype="multipart/form-data">
                             

                        <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">OwnerId</label>
                                <div class="col-sm-10">
                                    <input type="text" name="ownerid" value="<?= htmlspecialchars($report->ownerid) ?>" class="form-control" required>
                                </div>
                            </div>
                             

                             <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Current Date</label>
                                <div class="col-sm-10">
                                    <input type="date" name="currentdate" value="<?= htmlspecialchars($report->currentdate) ?>" class="form-control" required>
                                </div>
                            </div>

                            <!-- Shop Name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Owner Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="ownername" value="<?= htmlspecialchars($report->ownername) ?>" class="form-control" required>
                                </div>
                            </div>

                            <!-- Owner Name -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Phone</label>
                                <div class="col-sm-10">
                                    <input type="text" name="phone" value="<?= htmlspecialchars($report->phone) ?>" class="form-control" required>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Animal Barcode</label>
                                <div class="col-sm-10">
                                    <input type="text" name="animalcode" value="<?= htmlspecialchars($report->animalcode) ?>" class="form-control" required>
                                </div>
                            </div>

                            <!-- Alternate Phone -->
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Date/Time</label>
                                <div class="col-sm-10">
                                    <input type="text" name="date" value="<?= htmlspecialchars($report->date) ?>" class="form-control">
                                </div>
                            </div>
                            
                           
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Animal Name</label>
                                <div class="col-sm-10">
                                    <input type="text" name="animalname" value="<?= htmlspecialchars($report->animalname) ?>" class="form-control">
                                </div>
                            </div>

                             <div class="row mb-3">
    <label class="col-sm-2 col-form-label">Current Image</label>
    <div class="col-sm-10">

        <?php if (!empty($report->imagefile)): ?>
            <!-- Show existing image -->
            <img src="<?= base_url('uploads/'.$report->imagefile); ?>" 
                 alt="Current File" 
                 width="150" class="mb-2 d-block">

            <small class="text-muted">Upload new file to replace this image</small>
        <?php else: ?>
            <small class="text-muted">No image uploaded yet</small>
        <?php endif; ?>

        <!-- File input for new image -->
        <input type="file" name="imgfile" class="form-control mt-2" accept=".jpg,.jpeg,.png">
    </div>
</div>


                            

                            <!-- Submit buttons -->
                            <div class="row justify-content-end">
                                <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                    <a href="<?= site_url('Report/index'); ?>" class="btn btn-secondary">Back</a>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $this->load->view('includes/footer'); ?>
