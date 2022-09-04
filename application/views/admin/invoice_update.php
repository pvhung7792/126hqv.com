<div class="wrapper">
  <div class="content-wrapper">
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
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6 offset-md-3  col-sm-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Cập nhật</h3>
              </div>
              <form action="<?php echo base_url('admin/invoice/edit/'. $invoice['contract_id'] . '/' . $invoice['id']) ?>" method="post">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="month">Tháng</label>
                                <input type="number" class="form-control" name="month" id="month" value="<?php echo $invoice['month']; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="year">Năm</label>
                                <input type="number" class="form-control" name="year" id="year" value="<?php echo $invoice['year']; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="room_id">Số phòng</label>
                                <p><b><?php echo $this->admin_model->get_room_by_id($invoice['room_id'])->row('name') ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="room">Tiền phòng</label>
                                <p><b><?php echo format_price($invoice['room']) ?></b></p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số điện tháng trước</label>
                                <p><b><?php echo $invoice['pre_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số điện tháng này</label>
                                <p><b><?php echo $invoice['this_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Lượng điện sử dụng</label>
                                <p><b><?php echo $invoice['this_elec'] - $invoice['pre_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Thành tiền</label>
                                <p><b><?php echo format_price($invoice['electrical']) ?></b></p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số nước tháng trước</label>
                                <p><b><?php echo $invoice['pre_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số nước tháng này</label>
                                <p><b><?php echo $invoice['this_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Lượng nước sử dụng</label>
                                <p><b><?php echo $invoice['this_water'] - $invoice['pre_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Thành tiền</label>
                                <p><b><?php echo format_price($invoice['water']) ?></b></p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="discount">Tiền giảm</label>
                                <input type="number" class="form-control" name="discount" id="discount" value="<?php echo $invoice['discount']; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="discount">Tiền cộng thêm</label>
                                <input type="number" class="form-control" name="add" id="add" value="<?php echo $invoice['add']; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="note">Ghi chú</label>
                                <textarea name="note" id="note" class="form-control" cols="30" rows="5"><?php echo $invoice['note']; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <?php if ($invoice['token']) : ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="discount">Link</label>
                                <p id="detail_url"><a href="<?php echo base_url('home/invoice_detail?token='.$invoice['token']) ?>"><?php echo "Hóa đơn tiền phòng {$this->admin_model->get_room_by_id($invoice['room_id'])->row('name')} tháng {$invoice['month']}"; ?></a></p>
                                <button type="button" class="btn btn-warning text-white" onclick="myFunction()">Copy url</button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-6"></div>
                        <div class="col-md-6">
                            <table class="table borderless">
                                <tbody>
                                    <tr>
                                        <th>Tiền phòng</th>
                                        <td class="float-right"><?php echo format_price($invoice['room']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tiền điện</th>
                                        <td class="float-right"><?php echo format_price($invoice['electrical']) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Tiền nước</th>
                                        <td class="float-right"><?php echo format_price($invoice['water']) ?></td>
                                    </tr>
                                    <?php if($invoice['discount'] > 0): ?>
                                    <tr>
                                        <th>Tiền giảm</th>
                                        <td class="float-right"><?php echo format_price($invoice['discount']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if($invoice['add'] > 0): ?>
                                    <tr>
                                        <th>Tiền cộng thêm</th>
                                        <td class="float-right"><?php echo format_price($invoice['add']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <th>Tổng</th>
                                        <td class="float-right"><?php echo format_price($invoice['total']) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                  </div>
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Xác nhận</button>
                  <a href="<?php echo base_url('admin/contract_and_invoice/'.$invoice['contract_id']) ?>" class="btn btn-danger">Hủy</a>
                </div>
              </form>
            </div>

          </div>
        </div>
      </div>
    </section>
  </div>

<script>
function myFunction() {
    var copyText = document.getElementById("detail_url");
    navigator.clipboard.writeText(copyText.textContent);
    toastr.success('Url copied!')
}
</script>