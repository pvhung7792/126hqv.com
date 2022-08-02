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
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin/contract')  ?>">Admin</a></li>
              <li class="breadcrumb-item active">tạo hoá đơn</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-6 offset-md-3 col-sm-12">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Tạo mới</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="<?php echo base_url('admin/invoice_create') ?>" method="post">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="month">Tháng</label>
                                <select class="form-control" name="month" id="month">
                                    <?php $this_month = date("m"); ?>
                                    <?php for($i = 1; $i <= 12; $i++): ?>
                                    <option value="<?php echo $i ?>" <?php if($i == $this_month){echo 'selected';} ?>><?php echo $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="year">Năm</label>
                                <select class="form-control" name="year" id="year">
                                    <?php $this_year = date("Y"); ?>
                                    <option value="<?php echo $this_year - 1; ?>"><?php echo $this_year - 1 ?></option>
                                    <option value="<?php echo $this_year ?>" selected><?php echo $this_year ?></option>
                                    <option value="<?php echo $this_year + 1?>"><?php echo $this_year + 1?></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="room_id">Phòng</label>
                                <select class="form-control" name="room_id" id="room_id">
                                    <?php foreach($rooms as $room) : ?>
                                    <option value="<?php echo $room['id'] ?>"><?php echo $room['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Tạo</button>
                  <a href="<?php echo base_url('admin/invoices'); ?>" class="btn btn-danger">Quay lại</a>
                </div>
              </form>
            </div>

          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>