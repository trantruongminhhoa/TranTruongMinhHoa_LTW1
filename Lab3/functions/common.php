<?php

/**
 * Định dạng tiền tệ.
 * Tham số mặc định (default parameter): đơn vị "đ", 0 chữ số thập phân.
 *
 * Ví dụ: formatPrice(250000)               => 250.000 đ
 *        formatPrice(250000, "VNĐ", 2)     => 250.000,00 VNĐ
 *
 * @param float|int $price    Giá tiền
 * @param string    $currency Đơn vị tiền tệ
 * @param int       $decimals Số chữ số thập phân
 * @return string
 */
function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format($price, $decimals, ",", ".") . " $currency";
}

/**
 * Tính tổng số lượng sản phẩm.
 *
 * @param array $products Mảng chứa danh sách sản phẩm.
 * @return int Tổng số lượng sản phẩm trong danh sách
 */
function getTotalQuantity($products)
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'];
    }

    return $total;
}

/**
 * Tính tổng giá nhập của tất cả sản phẩm (Số lượng × Giá nhập).
 *
 * @param array $products Mảng chứa danh sách sản phẩm.
 * @return int
 */
function getTotalPrice($products)
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'] * $product['price'];
    }

    return $total;
}

/**
 * Hiển thị danh sách sản phẩm theo dạng bảng.
 * Các tham số $currency và $decimals có giá trị mặc định nên các lời gọi
 * cũ (chỉ truyền 2 tham số) vẫn hoạt động bình thường.
 *
 * @param array  $products   Danh sách sản phẩm.
 * @param string $tableTitle Tiêu đề bảng.
 * @param string $currency   Đơn vị tiền tệ.
 * @param int    $decimals   Số chữ số thập phân của giá.
 * @return void
 */
function showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)
{
    echo "<h3 class='mt-4 mb-3'>" . htmlspecialchars($tableTitle) . "</h3>";
    echo "<table class='table table-bordered table-hover table-striped align-middle'>";
    echo "
        <thead class='table-dark'>
            <tr>
                <th width='60'>STT</th>
                <th width='120'>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th width='120'>Số lượng</th>
                <th width='180' class='text-end'>Giá nhập</th>
            </tr>
        </thead>
        <tbody>
    ";

    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td>" . htmlspecialchars($product['id']) . "</td>";
        echo "<td>" . htmlspecialchars($product['proname']) . "</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product['price'], $currency, $decimals) . "</td>";
        echo "</tr>";
    }

    echo "
        </tbody>
        <tfoot class='table-warning fw-bold'>
            <tr>
                <td colspan='3' class='text-end'>Tổng cộng</td>
                <td class='text-center'>" . getTotalQuantity($products) . "</td>
                <td></td>
            </tr>
        </tfoot>
    ";
    echo "</table>";
}