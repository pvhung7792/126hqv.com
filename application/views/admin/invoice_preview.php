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
              <form action="<?php echo base_url('admin/invoice/add/' . $invoice_data['contract_id']) ?>" method="post">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="month">Tháng</label>
                                <input type="number" class="form-control" name="month" id="month" value="<?php echo $invoice_data['month']; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="year">Năm</label>
                                <input type="number" class="form-control" name="year" id="year" value="<?php echo $invoice_data['year']; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="room_id">Số phòng</label>
                                <p><b><?php echo $this->admin_model->get_room_by_id($invoice_data['room_id'])->row('name') ?></b></p>
                                <input type="number" class="form-control" name="room_id" id="room_id" value="<?php echo $invoice_data['room_id']; ?>" hidden>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="room">Tiền phòng</label>
                                <p><b><?php echo format_price($invoice_data['room']) ?></b></p>
                                <input type="number" class="form-control" name="room" id="room" value="<?php echo $invoice_data['room']; ?>" hidden>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số điện tháng trước</label>
                                <p><b><?php echo $invoice_data['last_month_elec'] ?></b></p>
                                <input type="number" class="form-control" name="pre_elec" value="<?php echo $invoice_data['last_month_elec']; ?>" hidden>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số điện tháng này</label>
                                <p><b><?php echo $invoice_data['this_month_elec'] ?></b></p>
                                <input type="number" class="form-control" name="this_elec" value="<?php echo $invoice_data['this_month_elec']; ?>" hidden>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Lượng điện sử dụng</label>
                                <p><b><?php echo $invoice_data['this_month_elec'] - $invoice_data['last_month_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Thành tiền</label>
                                <p><b><?php echo format_price($invoice_data['electrical']) ?></b></p>
                                <input type="number" class="form-control" name="electrical" value="<?php echo $invoice_data['electrical']; ?>" hidden>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số nước tháng trước</label>
                                <p><b><?php echo $invoice_data['last_month_water'] ?></b></p>
                                <input type="number" class="form-control" name="pre_water" value="<?php echo $invoice_data['last_month_water']; ?>" hidden>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số nước tháng này</label>
                                <p><b><?php echo $invoice_data['this_month_water'] ?></b></p>
                                <input type="number" class="form-control" name="this_water" value="<?php echo $invoice_data['this_month_water']; ?>" hidden>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Lượng nước sử dụng</label>
                                <p><b><?php echo $invoice_data['this_month_water'] - $invoice_data['last_month_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Thành tiền</label>
                                <p><b><?php echo format_price($invoice_data['water']) ?></b></p>
                                <input type="number" class="form-control" name="water" value="<?php echo $invoice_data['water']; ?>" hidden>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="discount">Tiền giảm</label>
                                <input type="number" class="form-control" name="discount" id="discount" value=0>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="discount">Tiền cộng thêm</label>
                                <input type="number" class="form-control" name="add" id="add" value=0>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="note">Ghi chú</label>
                                <textarea name="note" id="note" class="form-control" cols="30" rows="5"></textarea>
                            </div>
                        </div>
                    </div>
                  </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Xác nhận</button>
                  <a href="<?php echo base_url('admin/contract_and_invoice/'.$invoice_data['contract_id']) ?>" class="btn btn-danger">Hủy</a>
                  <button type="submit" name="submit" value="go_back" class="btn btn-success">Tạo và đến danh sách hóa đơn</button>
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