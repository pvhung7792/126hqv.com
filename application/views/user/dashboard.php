<div class="content-wrapper">
<div class="content-header">
    <div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
        <h1 class="m-0">Dashboard</h1>
        </div>
        <div class="col-sm-6">

        </div>
    </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
    <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
                <div class="small-box bg-info">
                <div class="inner">
                    <h3><i class="fa fa-receipt"></i></h3>

                    <p>Hóa đơn</p>
                </div>
                <div class="icon">
                    <i class="fa fa-receipt"></i>
                </div>
                    <a href="<?php echo base_url('user/invoice'); ?>" class="small-box-footer">Xem <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3><i class="fa fa-file-contract"></i></h3>

                <p>Hợp đồng</p>
              </div>
              <div class="icon">
                <i class="fa fa-file-contract"></i>
              </div>
              <a href="<?php echo base_url('user/contract'); ?>" class="small-box-footer">Xem <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><i class="fa fa-user"></i></h3>

                <p>Tài khoản</p>
              </div>
              <div class="icon">
                <i class="fa fa-user"></i>
              </div>
              <a href="<?php echo base_url('user/account'); ?>" class="small-box-footer">Xem <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
    </div>
</section>
</div>