<div class="wrapper">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div>
          <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin/contract')  ?>">Hợp đồng</a></li>
              <li class="breadcrumb-item active">chi tiết</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6 offset-md-3">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Thông tin hợp đồng</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="fas fa-house-user mr-1"></i> Số phòng</strong>
                            <p class="text-muted">
                            <?php echo $this->admin_model->get_room_by_id($contract['room_id'])->row('name'); ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-money-bill mr-1"></i> Giá thuê/ tháng</strong>
                            <p class="text-muted">
                            <?php echo $contract['price']; ?>
                            </p>
                        </div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="fas fa-bolt mr-1"></i> Số điện</strong>
                            <p class="text-muted">
                            <?php echo $contract['electrical']; ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-water mr-1"></i> Số nước</strong>
                            <p class="text-muted">
                            <?php echo $contract['water']; ?>
                            </p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <strong><i class="fas fa-clock mr-1"></i> Thời hạn hợp đồng</strong>
                            <p class="text-muted">
                            <?php echo $contract['duration'] . ' tháng'; ?>
                            </p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <strong><i class="fas fa-clock mr-1"></i> Ngày bắt đầu</strong>
                            <p class="text-muted">
                            <?php echo $contract['date_start']; ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-clock mr-1"></i> Ngày kết thúc</strong>
                            <p class="text-muted">
                            <?php echo $contract['date_end']; ?>
                            </p>
                        </div>
                    </div>
                    <hr>

                    <strong><i class="fas fa-pencil-alt mr-1"></i> Ghi chú</strong>
                    <p class="text-muted">
                    <?php echo $contract['note']; ?>
                    </p>
                </div>
                <div class="card-footer">
                  <a href="<?php echo base_url('admin/contract_form/update/'.$contract['id']) ?>" class="btn btn-primary">Cập nhật</a>
                  <a href="<?php echo base_url('admin/invoice_form/create/'.$contract['id']) ?>" class="btn btn-success">Tạo hóa đơn</a>
                </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>