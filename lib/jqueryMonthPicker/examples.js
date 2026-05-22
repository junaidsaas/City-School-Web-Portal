$(document).ready(function() {

    $('#AltMonthField2').MonthPicker({
        //SelectedMonth: 'Jan, 2016',
        MonthFormat: 'MM, yy', // Short month name, Full year.
        AltFormat: 'mm-yy', // ODBC time stamp.
        AltField: '#serverValue2' // Selector for hidden input.
    });

    
});
