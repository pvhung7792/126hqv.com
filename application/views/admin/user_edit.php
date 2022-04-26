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
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin/user')  ?>">Người dùng</a></li>
              <li class="breadcrumb-item active">cập nhật</li>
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
                <h3 class="card-title">Cập nhật người dùng</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="<?php echo base_url('admin/user/edit/'.$user_info['id']) ?>" method="post">
                <div class="card-body">
                  <div class="form-group">
                    <label for="name">Họ và tên</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Tên người dùng" value="<?php echo $user_info['name']; ?>">
                  </div>
                  <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" class="form-control" id="email" name="email" placeholder="Email" value="<?php echo $user_info['email']; ?>">
                  </div>
                  <div class="form-group">
                    <label for="room_id">Phòng</label>
                    <?php $rooms = $this->admin_model->get_all_room()->result_array(); ?>
                    <select id="room_id" name="room_id" class="form-control">
                        <?php foreach($rooms as $room): ?>
                        <option value="<?php echo $room['id']; ?>"
                        <?php if($room['id'] == $user_info['room_id']){echo "selected";} ?>
                        >
                            <?php echo $room['name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Số điện thoại" value="<?php echo $user_info['phone']; ?>">
                  </div>
                  <div class="form-group">
                    <label for="id_number">Số CMT/CCCD</label>
                    <input type="text" class="form-control" id="id_number" name="id_number" placeholder="Số CMT/CCCD" value="<?php echo $user_info['id_number']; ?>">
                  </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Cập nhật</button>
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