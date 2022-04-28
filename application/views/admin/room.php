<div class="wrapper">

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Quản lý phòng</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin')  ?>">Admin</a></li>
              <li class="breadcrumb-item active">phòng</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <a href="<?php echo base_url('admin/room_form/create') ?>" class="btn btn-primary">Thêm phòng</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>#</th>
                    <th>Tên</th>
                    <th>Tình trạng</th>
                    <th class="noExport">Hành động</th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php foreach($rooms as $key => $room): ?>
                        <tr>
                            <td><?php echo $key + 1; ?></td>
                            <td><a href="<?php echo base_url('admin/room_form/update/' . $room['id']); ?>"><?php echo $room['name']; ?></a></td>
                            <td>
                                <?php if($room['status'] == 0): ?>
                                    <span class="badge bg-danger">Còn trống</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Đang thuê</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-info dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="<?php echo base_url('admin/room_form/update/' . $room['id']); ?>">Sửa</a>
                                    <a class="dropdown-item" href="#" onclick="return confirm_modal('<?php echo base_url('admin/room/delete/' . $room['id']); ?>')">Xóa</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>



