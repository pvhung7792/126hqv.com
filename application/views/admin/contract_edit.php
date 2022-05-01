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
              <li class="breadcrumb-item active">sửa hợp đồng</li>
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
                <h3 class="card-title">Sửa hợp đồng</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="<?php echo base_url('admin/contract/edit/'.$contract['id']) ?>" method="post">
                <div class="card-body">
                  <div class="form-group">
                    <label for="room">Phòng</label>
                    <select class="form-control" name="room_id" id="room">
                      <?php foreach($rooms as $room): ?>
                      <option value="<?php echo $room['id'] ?>" <?php if($contract['room_id'] == $room['id']){ echo 'selected';} ?>><?php echo $room['name'] ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="row">
                    <div class="col-md-6 col-sm-6">
                      <div class="form-group">
                        <label for="price">Giá/tháng</label>
                        <input type="number" class="form-control" name="price" id="price" value="<?php echo $contract['price'] ?>" required>
                      </div>
                    </div>
                    <div class="col-md-6 col-sm-6">
                      <div class="form-group">
                        <label for="duration">Thời hạn</label>
                        <select class="form-control" name="duration" id="duration">
                          <option value="3" <?php if($contract['duration'] == 3){ echo 'selected';} ?>>3 tháng</option>
                          <option value="6" <?php if($contract['duration'] == 6){ echo 'selected';} ?>>6 tháng</option>
                          <option value="9" <?php if($contract['duration'] == 9){ echo 'selected';} ?>>9 tháng</option>
                          <option value="12" <?php if($contract['duration'] == 12){ echo 'selected';} ?>>12 tháng</option>
                          <option value="24" <?php if($contract['duration'] == 24){ echo 'selected';} ?>>24 tháng</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label for="note">Ghi chú</label>
                    <textarea name="note" id="note" class="form-control" cols="30" rows="5" value="<?php echo $contract['note'] ?>"></textarea>
                  </div>
                  <div class="row">
                    <div class="col-md-6 col-sm-6">
                      <div class="form-group">
                        <label for="electrical">Số điện</label>
                        <input type="number" class="form-control" name="electrical" id="electrical" value="<?php echo $contract['electrical'] ?>" required>
                      </div>
                    </div>
                    <div class="col-md-6 col-sm-6">
                      <div class="form-group">
                        <label for="water">Số nước</label>
                        <input type="number" class="form-control" name="water" id="water" value="<?php echo $contract['water'] ?>" required>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6 col-sm-6">
                      <div class="form-group">
                        <label for="date_start">Ngày bắt đầu</label>
                        <input type="date" class="form-control" name="date_start" id="date_start" value="<?php echo $contract['date_start'] ?>">
                      </div>
                    </div>
                    <div class="col-md-6 col-sm-6">
                      <div class="form-group">
                        <label for="date_end">Ngày hết hạn</label>
                        <input type="date" class="form-control" name="date_end" id="date_end" value="<?php echo $contract['date_end'] ?>">
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Sửa</button>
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