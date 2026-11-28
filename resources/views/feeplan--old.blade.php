<table search="true" class="table table-bordered table-warning" id="" role="grid" aria-describedby="DataTables_Table_0_info" style="width: 100%;">
<thead>
<tr role="row" class="table-dark">
    <th>Fee Types </th>
    <th>Amount</th>

    <th>Discount</th>
    <th>Fee After Discount</th>

    
   
    </tr>
</thead>
<tbody>
@php
$sum=0;


@endphp
@foreach($fee as $f)

<tr role="row" class="odd">

<th><input type="hidden" name="fee_id" value="{{$f->id}}">{{$f->name}} </th>
<td>
<div class="">
<input type="number" required id="am{{$f->id}}" name="amount" readonly class="form-control" value="{{$f->amount}}">
</div>    

</td>

<td><input type="number" oninput="calc({{$f->id}})" id="dis{{$f->id}}" min="0" required name="discount" class="form-control" value="0">
 </td>

<td id="total{{$f->id}}">{{$f->amount}}</td>






</tr>
@php
$sum=$sum+$f->amount;


@endphp

@endforeach
<tr class="table-danger">
<th>Total </th>

<th>
<input id="total_fixed" readonly type="number" name="total_fixed" value="{{$sum}}">    

</th>

<th id="tdiscount"><input id="discount_total" readonly type="number" name="discount_total" value="0"></th>

<th id="total_after"><input id="total" readonly type="number" name="total" value="{{$sum}}"></th>

</tr>
</tbody>
</table>





<script>
function calc(id) {

   
    var discount = document.getElementById("dis" + id);
    var amount = document.getElementById("am" + id);
    var total = document.getElementById("total" + id);
    
    var discountValue = parseFloat(discount.value);
    var amountValue = parseFloat(amount.value);

    // Check if the discount is greater than the amount
    if (discountValue > amountValue) {
        alert("Discount cannot be greater than the amount.");
        discount.value = 0; // Reset the discount value to the amount
    }
     

    var gtotal = parseFloat(amount.value) - parseFloat(discount.value);
    total.innerHTML = gtotal.toFixed(2); // Display the result with two decimal places

    var tdiscount = 0;
    var tafter = 0;

    @foreach($fee as $f)
        tdiscount += parseFloat(document.getElementById("dis{{$f->id}}").value);
        tafter += parseFloat(document.getElementById("am{{$f->id}}").value);
    @endforeach

    // Display the calculated totals
    //document.getElementById("tdiscount").innerHTML = tdiscount.toFixed(2);
    var finalTotal = tafter - tdiscount;
   // document.getElementById("total_after").innerHTML = finalTotal.toFixed(2);    


    document.getElementById("discount_total").value = tdiscount;
    document.getElementById("total").value = finalTotal.toFixed(2);

}
</script>
