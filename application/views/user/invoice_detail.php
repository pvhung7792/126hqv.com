<div class="wrapper">
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div>
          <div class="col-sm-6">

          </div>
        </div>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6 offset-md-3 col-sm-12" id="invoice">
            <div class="card card-primary">
              <div class="card-header d-print-none" id="abc">
                <h3 class="card-title">Hóa đơn phòng <?php echo $this->admin_model->get_room_by_id($invoice['room_id'])->row('name') ?></h3>
              </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <h3>Hóa đơn phòng trọ</h3>
                        </div>
                        <div class="col-md-12">
                            <p>Địa chỉ: <b>Số 7 - dãy B1 ngõ 126, đường Hoàng Quốc Việt, Phường Nghĩa Tân, Quận Cầu Giấy, Thành phố Hà Nội</b></p>
                            <p>Phòng số: <b><?php echo $this->admin_model->get_room_by_id($invoice['room_id'])->row('name') ?></b> </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="month">Thời gian</label>
                                <p><b>Tháng <?php echo $invoice['month']; ?> năm <?php echo $invoice['year']; ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-6">
                            <div class="form-group">
                                <label for="month">Thanh toán</label>
                                <div>
                                <?php if($invoice['status'] == 0): ?>
                                <span class="badge bg-danger">Chưa thanh toán</span>
                                <?php elseif($invoice['status'] == 1): ?>
                                <span class="badge bg-warning">Đang chờ xác nhận</span>
                                <?php elseif($invoice['status'] == 2): ?>
                                <span class="badge bg-success">Đã thanh toán</span>
                                <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label>Tiền điện</label>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Chỉ số đầu</label>
                                <p><b><?php echo $invoice['pre_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Chỉ số cuối</label>
                                <p><b><?php echo $invoice['this_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số lượng</label>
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
                        <div class="col-md-12">
                            <label>Tiền nước</label>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Chỉ số đầu</label>
                                <p><b><?php echo $invoice['pre_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Chỉ số cuối</label>
                                <p><b><?php echo $invoice['this_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="form-group">
                                <label>Số lượng</label>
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
                    <?php if($invoice['note']): ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="note">Ghi chú</label>
                                <p><b><?php echo $invoice['note'] ?></b></p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="row flex-column-reverse flex-md-row">
                        <div class="col-md-6 text-center">
                            <?php if($invoice['status'] == 2): ?>
                            <p><b>Chủ trọ:</b></p>
                            <img src="<?php echo base_url('uploads/general/my-signature-1.png') ?>" alt="" style="max-height:120px">
                            <p><b>Phạm Việt Hưng</b></p>
                            <?php endif; ?>
                        </div>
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
                  <?php if ($this->input->get('token')): ?>
                <div class="card-footer">
                    <?php if($invoice['status'] == 0): ?>
                    <a href="<?php echo base_url('home/confirm_payment/?token='.$this->input->get('token')) ?>" class="btn btn-success">Yêu cầu xác nhận thanh toán</a>
                    <?php endif; ?>
                    <?php if($invoice['status'] == 1): ?>
                    <a href="<?php echo base_url('home/cancel_confirm_payment/?token='.$this->input->get('token')) ?>" class="btn btn-danger">Hủy yêu cầu xác nhận thanh toán</a>
                    <?php endif; ?>
                    <?php if($invoice['status'] == 2): ?>
                    <a href="javascript:window.print()" class="btn btn-primary d-print-none"><i class="mdi mdi-printer"></i> In hóa đơn</a>
                    <?php endif; ?>
                </div>
                        <?php else: ?>
                <div class="card-footer">
                    <?php if($invoice['status'] == 0): ?>
                    <a href="<?php echo base_url('user/confirm_payment/'.$invoice['id']) ?>" class="btn btn-success">Yêu cầu xác nhận thanh toán</a>
                    <?php endif; ?>
                    <?php if($invoice['status'] == 1): ?>
                    <a href="<?php echo base_url('user/cancel_confirm_payment/'.$invoice['id']) ?>" class="btn btn-danger">Hủy yêu cầu xác nhận thanh toán</a>
                    <?php endif; ?>
                    <?php if($invoice['status'] == 2): ?>
                    <a href="javascript:window.print()" class="btn btn-primary d-print-none"><i class="mdi mdi-printer"></i> In hóa đơn</a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php if($invoice['status'] == 0): ?>
            <div class="card card-primary">
                <div class="card-header" id="abc">
                    <h3 class="card-title">Hướng dẫn thanh toán</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <b>Hình thức: Chuyển khoản</b>
                            <p>Ngân hàng: <b><?php echo get_setting('bank_name'); ?></b></p>
                            <p>Số tài khoản: <b><?php echo get_setting('bank_number'); ?></b></p>
                            <p>Chủ tài khoản: <b><?php echo get_setting('bank_owner'); ?></b></p>
                            <p>Nội dung: <b><?php echo 'P'.(isset($_GET['token'])?$room_name : $this->user_model->get_user_room()).' T'.$invoice['month'] ?></b></p>
                            <p>Sau khi chuyển khoản, ấn vào nút <b>"Yêu cầu xác nhận thanh toán"</b> để admin xác minh thanh toán.</p>
                        </div>
                        <div class="col-md-12">
                            <b>Hình thức: Khác</b>
                            <p>Liên hệ sđt/zalo: <b>0365796803 - Hưng</b></p>
                        </div>
                    </div>
                    <hr>
                </div>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>
  </div>