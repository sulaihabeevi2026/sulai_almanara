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
                        <h5 class="mb-0"> View Report Details</h5>
                    </div>

                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>ID</th>
                                <td><?= htmlspecialchars($report->id); ?></td>
                            </tr>
                            <tr>
                                <th>OwnerID</th>
                                <td><?= htmlspecialchars($report->ownerid); ?></td>
                            </tr>

                            <tr>
                                <th>Current Date</th>
                                <td><?= htmlspecialchars($report->currentdate); ?></td>
                            </tr>
                            <tr>
                                <th>Owner Name</th>
                                <td><?= htmlspecialchars($report->ownername); ?></td>
                            </tr>
                           
                            <tr>
                                <th>Phone</th>
                                <td><?= htmlspecialchars($report->phone); ?></td>
                            </tr>
                            <tr>
                                <th>Animal Barcode</th>
                                <td><?= htmlspecialchars($report->animalcode); ?></td>
                            </tr>
                            <tr>
                                <th>Date/Time</th>
                                <td><?= htmlspecialchars($report->date); ?></td>
                            </tr>
                             <tr>
                                <th>Animal Name</th>
                                <td><?= htmlspecialchars($report->animalname); ?></td>
                            </tr>
                            <tr>
                           <th>Image Preview</th>
                             <td>
                              <?php if (!empty($report->imagefile)): ?>
                              <a href="<?= base_url('uploads/' . $report->imagefile); ?>" 
                                target="_blank" 
                                class="btn btn-primary btn-sm">
                                 View Image
                             </a>

                             <?php else: ?>
                             <small class="text-muted">No image uploaded yet</small>
                            <?php endif; ?>
                              </td>

                           </tr>

                        </table>

                        <a href="<?= site_url('Report/index'); ?>" class="btn btn-secondary mt-3">Back</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $this->load->view('includes/footer'); ?>
