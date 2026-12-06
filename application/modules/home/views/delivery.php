<!-- thank-you section start -->
<section class="section-big-py-space light-layout">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="success-text">
                    <h2>Danh sách</h2>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Section ends -->
<!-- pricing banner start -->
<section class="pricing-table1 mb-5">
    <div class="custom-container">
        <?php if($orders) { ?>
        <div class="title6">
            <h4>Danh sách bill chờ hủy</h4>
        </div>
        <div class="row">
            <?php foreach($orders as $v){ ?>
            <div class="col-xl-3 col-lg-3 col-md-3 col-12">
                <div class="pricing-box mb-3">
                    <div class="pricing-header">
                        <h2>#<?=$v->orderId;?></h2>
                    </div>
                    <div class="pricing-body">
                        <h1 class="py-3 fs-2"><?=number_format($v->grandtotal);?></h1>
                        <?php $products = unserialize($v->detailcart);?>
                        <ul>
                            <?php foreach($products as $p){ ?>
                            <li><a href="javascript:void(0)" class="d-flex flex-column">
                                    <p class="fw-bold">
                                        <?=$p->name;?><?php if ($p->size != '') { echo "(".$p->size.")";}?></p>
                                    <?php if ($p->topping != '') { echo "<span class='fst-italic'>".$p->topping."</span>";}?>
                                    <span class='fst-italic'>SL: <?=$p->amount ?></span>
                                </a> </li>
                            <?php } ?>
                        </ul>
                        <a href="javascript:void(0)" class="btn btn-rounded btn-block" disabled>Chờ hủy</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</section>
<!-- pricing banner end -->
<!-- pricing banner start -->
<section class="pricing-table1 mb-5">
    <div class="custom-container">
        <?php if($banking) { ?>
        <?php
            // Tính tổng trước khi hiển thị
            $banking_total = 0;
            foreach($banking as $v){
                $banking_total += $v->grandtotal;
            }
        ?>
        <div class="title6">
            <h4>Tổng Ck: <?=number_format($banking_total);?></h4>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <table class="table cart-table table-responsive-xs">
                    <thead>
                        <tr class="table-head">
                            <th scope="col">TN</th>
                            <th scope="col">Số Ly</th>
                            <th scope="col">Chi tiết</th>
                            <th scope="col">TT CK</th>
                        </tr>
                    </thead>

                    <?php foreach($banking as $v){ ?>
                    <tbody>
                        <tr>
                            <td>
                                <h4>#<?=$v->fullname;?></h4>
                            </td>
                            <td>
                                <?php 
                                    $finalamount=0;
                                    $products = unserialize($v->detailcart);
                                    foreach($products as $p){
                                        $finalamount += $p->amount;
                                    } 
                                ?>
                                <span>SL: <?=$finalamount ?></span>
                            </td>
                            <td>
                                <div class="responsive-data">
                                    <h4 class="price"><?=number_format($v->grandtotal);?></h4>
                                </div>
                                <span class="dark-data"></span><?=$v->created ?>
                            </td>
                            <td>
                                <a href="javascript:void(0)" onclick="createQRBankingLink('<?=$v->orderId?>', <?=$v->grandtotal?>)">Mã CK</a>
                            </td>
                        </tr>
                    </tbody>

            <?php } ?>
                </table>
            </div>

        </div>

        <?php } ?>
    </div>
</section>
<!-- pricing banner end -->

<div class="modal fade" id="bankingQrModal" tabindex="-1" role="dialog" aria-labelledby="bankingQrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bankingQrModalLabel">Thông tin chuyển khoản</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body text-center">
                <img id="transferQr" class="img-fluid mb-3" style="max-width: 350px;" alt="QR chuyển khoản">

                <div class="text-start text-center">
                    <p class="mb-2"><strong><span id="transferBankBranch"></span></strong> - <strong><span id="transferAccountNo"></span></strong></p>
                    <p class="mb-2"><strong>Số tiền:</strong> <span id="transferAmount"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
    function formatBankAmount(amount) {
        return new Intl.NumberFormat('vi-VN').format(amount) + ' đ';
    }

    function createQRBankingLink(orderCode, totalPrice) {
        var infoBank = <?= json_encode(isset($store) ? $store : null); ?>;

        if (!infoBank || !infoBank.bank_code || !infoBank.bank_number) {
            alert('Chưa cấu hình thông tin tài khoản ngân hàng.');
            return;
        }

        var bankCode = String(infoBank.bank_code);
        var accountNo = String(infoBank.bank_number);
        var accountName = String(infoBank.bank_name || '');
        var bankBranch = String(infoBank.bank_branch || bankCode.toUpperCase());
        var amount = Math.max(0, Math.round(Number(totalPrice || 0)));
        var content = String(orderCode || '').replace(/[^A-Za-z0-9]/g, '');
        var qrUrl = 'https://img.vietqr.io/image/'
            + encodeURIComponent(bankCode) + '-' + encodeURIComponent(accountNo)
            + '-qr_only.png?amount=' + amount
            + '&addInfo=' + encodeURIComponent(content)
            + '&accountName=' + encodeURIComponent(accountName);

        document.getElementById('transferQr').src = qrUrl;
        document.getElementById('transferBankBranch').textContent = bankBranch;
        document.getElementById('transferAccountNo').textContent = accountNo;
        document.getElementById('transferAmount').textContent = formatBankAmount(amount);

        var modalElement = document.getElementById('bankingQrModal');

        if (typeof jQuery !== 'undefined' && typeof jQuery(modalElement).modal === 'function') {
            jQuery(modalElement).modal('show');
        } else if (window.bootstrap && bootstrap.Modal) {
            if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            } else {
                new bootstrap.Modal(modalElement).show();
            }
        } else {
            modalElement.style.display = 'block';
            modalElement.classList.add('show');
            modalElement.setAttribute('aria-modal', 'true');
        }
    }
</script>
