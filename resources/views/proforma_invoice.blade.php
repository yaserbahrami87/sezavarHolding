@component('master.index')



<!-- Customer Info -->
    <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
        <h2 class="text-lg font-bold mb-6 border-b pb-3">اطلاعات مشتری</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <input type="text" placeholder="نام مشتری"
                   class="border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            <input type="text" placeholder="شماره تماس"
                   class="border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
            <input type="text" placeholder="آدرس پروژه"
                   class="border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
        <h2 class="text-lg font-bold mb-6 border-b pb-3">اقلام سفارش</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-center">
                <thead class="bg-gray-200">
                <tr>
                    <th class="p-3">نوع محصول</th>
                    <th class="p-3">سایز</th>
                    <th class="p-3">وزن (تن)</th>
                    <th class="p-3">قیمت هر تن (تومان)</th>
                    <th class="p-3">جمع</th>
                    <th class="p-3">حذف</th>
                </tr>
                </thead>
                <tbody id="invoiceItems"></tbody>
            </table>
        </div>

        <button onclick="addRow()"
                class="mt-6 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
            + افزودن ردیف
        </button>
    </div>

    <!-- Payment -->
    <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
        <h2 class="text-lg font-bold mb-6 border-b pb-3">اطلاعات پرداخت</h2>
        <div class="grid md:grid-cols-2 gap-6">
            <select class="border rounded-lg p-3">
                <option>نقدی</option>
                <option>چک</option>
                <option>حواله بانکی</option>
            </select>
            <input type="date" class="border rounded-lg p-3">
        </div>
    </div>

    <!-- Total -->
    <div class="bg-slate-900 text-white rounded-2xl shadow-xl p-6 flex justify-between items-center">
        <span class="text-lg font-bold">مبلغ کل فاکتور:</span>
        <span id="grandTotal" class="text-2xl font-bold">0 تومان</span>
    </div>

</div>

@slot('footerScript')
    <script>

        function addRow() {
            const table = document.getElementById("invoiceItems");

            const row = document.createElement("tr");
            row.innerHTML = `
    <td class="p-2">
      <select class="border p-2 rounded-lg w-full">
        <option>میلگرد</option>
        <option>تیرآهن</option>
        <option>ورق</option>
        <option>نبشی</option>
      </select>
    </td>
    <td class="p-2">
      <input type="text" placeholder="مثلا 16" class="border p-2 rounded-lg w-full">
    </td>
    <td class="p-2">
      <input type="number" step="0.1" class="border p-2 rounded-lg w-full weight" oninput="calculateTotal()">
    </td>
    <td class="p-2">
      <input type="number" class="border p-2 rounded-lg w-full price" oninput="calculateTotal()">
    </td>
    <td class="p-2 total">0</td>
    <td class="p-2">
      <button onclick="removeRow(this)" class="text-red-600">
        <i class="ri-delete-bin-line text-lg"></i>
      </button>
    </td>
  `;

            table.appendChild(row);
        }

        function removeRow(btn) {
            btn.closest("tr").remove();
            calculateTotal();
        }

        function calculateTotal() {
            let grandTotal = 0;

            document.querySelectorAll("#invoiceItems tr").forEach(row => {
                const weight = parseFloat(row.querySelector(".weight")?.value) || 0;
                const price = parseFloat(row.querySelector(".price")?.value) || 0;
                const total = weight * price;

                row.querySelector(".total").innerText = total.toLocaleString();
                grandTotal += total;
            });

            document.getElementById("grandTotal").innerText =
                grandTotal.toLocaleString() + " تومان";
        }

        addRow();

    </script>
@endslot
@endcomponent
