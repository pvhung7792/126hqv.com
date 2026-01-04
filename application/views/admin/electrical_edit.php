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
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin/electrical')  ?>">Admin</a></li>
              <li class="breadcrumb-item active">điện</li>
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
          <div class="col-md-6 offset-md-3">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Cập nhật</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="<?php echo base_url('admin/electrical/edit') ?>" method="post">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="month">Tháng</label>
                                <input type="number" class="form-control" name="month" id="month" value="<?php echo $month; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="year">Năm</label>
                                <input type="number" class="form-control" name="year" id="year" value="<?php echo $year; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <?php foreach($rooms as $room): ?>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="value-<?php echo $room['id']; ?>">Phòng <?php echo $room['name']; ?></label>
                                <input type="number" class="form-control" name="value[<?php echo $room['id']; ?>]" id="value-<?php echo $room['id']; ?>" value="<?php echo $room['value']; ?>" required>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Sửa</button>
                </div>
              </form>
            </div>

            <?php 
            if ($last_month):
              $total = 0;  
            ?>
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Điện sử dụng</h3>
              </div>
              <div class="card-body">
                <div class="row">
                    <?php 
                    foreach($rooms as $key => $room):
                      $elect_used = $room['value'] - $last_month[$key]['value'];
                      $total += $elect_used;
                    ?>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="value-<?php echo $room['id']; ?>">Phòng <?php echo $room['name']; ?></label>
                            <input type="number" readonly class="form-control" value="<?php echo $elect_used ; ?>">
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="total">Tổng:</label>
                            <input type="number" readonly class="form-control" value="<?php echo $total ; ?>" >
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="total">Tổng tiền:</label>
                            <p><?php echo format_price($total * get_setting('electrical_price')) ; ?></p>
                        </div>
                    </div>
                </div>
              </div>
            </div>
            <?php endif; ?>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>