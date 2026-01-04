<div class="wrapper">

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Quản lý hợp đồng</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin')  ?>">Admin</a></li>
              <li class="breadcrumb-item active">hợp đồng</li>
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
                <a href="<?php echo base_url('admin/contract_form/create') ?>" class="btn btn-primary">Thêm hợp đồng</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Phòng</th>
                      <th>Giá</th>
                      <th>Thời hạn</th>
                      <th>Ngày bắt đầu</th>
                      <th>Ngày hết hạn</th>
                      <th class="no-sort">Hành động</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach($contracts as $key => $contract): ?>
                        <tr>
                            <td><?php echo $key + 1; ?></td>
                            <td><a href="<?php echo base_url('admin/contract_and_invoice/'.$contract['id']) ?>"><?php echo $contract['room_name']; ?></a></td>
                            <td><?php echo format_price($contract['price']); ?></td>
                            <td><?php echo $contract['duration'].' tháng'; ?></td>
                            <td><?php echo date( 'd-m-Y', strtotime($contract['date_start'])); ?></td>
                            <td><?php echo date( 'd-m-Y', strtotime($contract['date_end'])); ?></td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-info dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item" href="<?php echo base_url('admin/contract_form/update/' . $contract['id']); ?>">Sửa</a>
                                    <a class="dropdown-item" href="#" onclick="return confirm_modal('<?php echo base_url('admin/contract/delete/' . $contract['id']); ?>')">Xóa</a>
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



