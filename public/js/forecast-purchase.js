$(document).ready(function () {
    // Load sales forecast details
    $('#forecast_id').change(function () {
        let forecastId = $(this).val();
        if (forecastId) {
            $.ajax({
                url: '/forecast-purchase/get-sales-details/' + forecastId,
                type: 'GET',
                success: function (response) {
                    let details = response.details;
                    let html = `
                        <h4>Detail Bahan Baku</h4>
                        <table class="table table-bordered" id="materialTable">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Bahan Baku</th>
                                    <th>Qty Dibutuhkan</th>
                                    <th>Satuan</th>
                                    <th>Supplier</th>
                                    <th>Qty Beli</th>
                                    <th>Harga Satuan</th>
                                    <th>Total Harga</th>
                                    <th>HPP</th>
                                </tr>
                            </thead>
                            <tbody>`;

                    details.forEach(function (detail) {
                        html += `
                            <tr>
                                <td>${detail.product_name}</td>
                                <td>
                                    <input type="hidden" name="details[${detail.product_id}][product_id]" value="${detail.product_id}">
                                    <input type="hidden" name="details[${detail.product_id}][total_product_qty]" value="${detail.qty}">
                                    ${detail.materials.map(material => `
                                        <div class="mb-2">
                                            <input type="hidden" name="details[${detail.product_id}][materials][${material.product_id}][material_id]" value="${material.product_id}">
                                            ${material.product_name}
                                        </div>
                                    `).join('')}
                                </td>
                                <td>
                                    ${detail.materials.map(material => `
                                        <div class="mb-2">
                                            <input type="number" class="form-control qty-need" 
                                                name="details[${detail.product_id}][materials][${material.product_id}][qty_need]" 
                                                value="${material.qty * detail.qty}" 
                                                data-product="${detail.product_id}" 
                                                data-material="${material.product_id}" 
                                                readonly>
                                        </div>
                                    `).join('')}
                                </td>
                                <td>
                                    ${detail.materials.map(material => `
                                        <div class="mb-2">
                                            <input type="hidden" name="details[${detail.product_id}][materials][${material.product_id}][unit_kecil_need]" value="${material.unit_id}">
                                            ${material.unit_name}
                                        </div>
                                    `).join('')}
                                </td>
                                <td>
                                    ${detail.materials.map(material => `
                                        <div class="mb-2">
                                            <select class="form-control supplier-select" 
                                                name="details[${detail.product_id}][materials][${material.product_id}][supplier_det_id]"
                                                data-product="${detail.product_id}" 
                                                data-material="${material.product_id}" required>
                                                <option value="">Pilih Supplier</option>
                                                ${material.suppliers.map(supplier => `
                                                    <option value="${supplier.id}" 
                                                        data-unit="${supplier.unit_id}"
                                                        data-price="${supplier.unit_price}"
                                                        data-convertion="${supplier.convertion_value}">
                                                        ${supplier.supplier_name} (Rp ${supplier.unit_price.toLocaleString()})
                                                    </option>
                                                `).join('')}
                                            </select>
                                        </div>
                                    `).join('')}
                                </td>
                                <td>
                                    ${detail.materials.map(material => `
                                        <div class="mb-2">
                                            <input type="number" class="form-control qty-buy" 
                                                name="details[${detail.product_id}][materials][${material.product_id}][qty]" 
                                                data-product="${detail.product_id}" 
                                                data-material="${material.product_id}" 
                                                readonly>
                                        </div>
                                    `).join('')}
                                </td>
                                <td>
                                    ${detail.materials.map(material => `
                                        <div class="mb-2">
                                            <input type="number" class="form-control unit-price" 
                                                name="details[${detail.product_id}][materials][${material.product_id}][unit_price]" 
                                                data-product="${detail.product_id}" 
                                                data-material="${material.product_id}" 
                                                readonly>
                                        </div>
                                    `).join('')}
                                </td>
                                <td>
                                    ${detail.materials.map(material => `
                                        <div class="mb-2">
                                            <input type="number" class="form-control total-price" 
                                                name="details[${detail.product_id}][materials][${material.product_id}][total_price]" 
                                                data-product="${detail.product_id}" 
                                                data-material="${material.product_id}" 
                                                readonly>
                                        </div>
                                    `).join('')}
                                </td>
                                <td>
                                    ${detail.materials.map(material => `
                                        <div class="mb-2">
                                            <input type="number" class="form-control hpp-price" 
                                                name="details[${detail.product_id}][materials][${material.product_id}][hpp_price]" 
                                                data-product="${detail.product_id}" 
                                                data-material="${material.product_id}" 
                                                readonly>
                                        </div>
                                    `).join('')}
                                </td>
                            </tr>`;
                    });

                    html += `</tbody></table>`;
                    $('#materialContainer').html(html);

                    // Initialize supplier selection
                    $('.supplier-select').change(function () {
                        let productId = $(this).data('product');
                        let materialId = $(this).data('material');
                        let selectedOption = $(this).find('option:selected');

                        let unitId = selectedOption.data('unit');
                        let unitPrice = selectedOption.data('price');
                        let convertionValue = selectedOption.data('convertion');
                        let qtyNeed = parseFloat($(`input.qty-need[data-product="${productId}"][data-material="${materialId}"]`).val());

                        // Set values
                        $(`input.qty-buy[data-product="${productId}"][data-material="${materialId}"]`).val(qtyNeed);
                        $(`input.unit-price[data-product="${productId}"][data-material="${materialId}"]`).val(unitPrice);

                        // Calculate totals
                        let totalPrice = qtyNeed * unitPrice;
                        let hppPrice = totalPrice / parseFloat($(`input[name="details[${productId}][total_product_qty]"]`).val());

                        $(`input.total-price[data-product="${productId}"][data-material="${materialId}"]`).val(totalPrice.toFixed(2));
                        $(`input.hpp-price[data-product="${productId}"][data-material="${materialId}"]`).val(hppPrice.toFixed(2));

                        // Set hidden fields
                        $(`input[name="details[${productId}][materials][${materialId}][unit_id]"]`).val(unitId);
                        $(`input[name="details[${productId}][materials][${materialId}][convertion_value]"]`).val(convertionValue);
                        $(`input[name="details[${productId}][materials][${materialId}][qty_small]"]`).val(qtyNeed * convertionValue);
                    });
                }
            });
        }
    });
});