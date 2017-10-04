<?php 
    /**
     * Mix of __ and htmlchars functions
     * This is temporary function and is only being used in this file
     */
    function __hc()
    {
        $args = func_get_args();
        return "'".htmlchars(call_user_func_array("__", $args))."'";
    }
?>

<script type="text/javascript" charset="utf-8">
    var __ = function(msgid) 
    {
        return window.i18n[msgid] || msgid;
    };

    window.i18n = {
        'Are you sure?': <?= __hc('Are you sure?')?>,
        'It is not possible to get back removed data!': <?= __hc("It is not possible to get back removed data!") ?>,
        'Yes, Delete': <?= __hc("Yes, Delete") ?>,
        'Cancel': <?= __hc("Cancel") ?>,
        'Fill required fields': <?= __hc("Fill required fields.") ?>,
        'Please select at least 2 media album post.': <?= __hc("Please select at least 2 media album post.") ?>,
        'Please select one media for story post.': <?= __hc("Please select one media for story post.") ?>,
        'Please select one media for post.': <?= __hc("Please select one media for post.") ?>,
        'Please select at least one Instagram account.': <?= __hc("Please select at least one Instagram account.") ?>,
        'Oops! An error occured. Please try again later!': <?= __hc("Oops! An error occured. Please try again later!") ?>,
        'Use the TAB key to insert emoji faster': <?= __hc('Use the TAB key to insert emoji faster') ?>,
        'Total Posts': <?= __hc("Total Posts") ?>,
        'Followers': <?= __hc("Followers") ?>,
        'Following': <?= __hc("Following") ?>,
        'Uploading...': <?= __hc("Uploading...") ?>
    };

    $.fn.datepicker.language['<?= ACTIVE_LANG ?>'] = {
        days: [<?= __hc("Sunday") ?>, <?= __hc("Monday") ?>, <?= __hc("Tuesday") ?>, <?= __hc("Wednesday") ?>, <?= __hc("Thursday") ?>, <?= __hc("Friday") ?>, <?= __hc("Saturday") ?>],
        daysShort: [<?= __hc('Sun') ?>, <?= __hc('Mon') ?>, <?= __hc('Tue') ?>, <?= __hc('Wed') ?>, <?= __hc('Thu') ?>, <?= __hc('Fri') ?>, <?= __hc('Sat') ?>],
        daysMin: [<?= __hc('Su') ?>, <?= __hc('Mo') ?>, <?= __hc('Tu') ?>, <?= __hc('We') ?>, <?= __hc('Th') ?>, <?= __hc('Fr') ?>, <?= __hc('Sa') ?>],
        months: [<?= __hc('January') ?>,<?= __hc('February') ?>,<?= __hc('March') ?>,<?= __hc('April') ?>,<?= __hc('May') ?>,<?= __hc('June') ?>, <?= __hc('July') ?>,<?= __hc('August') ?>,<?= __hc('September') ?>,<?= __hc('October') ?>,<?= __hc('November') ?>,<?= __hc('December') ?>],
        monthsShort: [<?= __hc('Jan') ?>, <?= __hc('Feb') ?>, <?= __hc('Mar') ?>, <?= __hc('Apr') ?>, <?= __hc('May') ?>, <?= __hc('Jun') ?>, <?= __hc('Jul') ?>, <?= __hc('Aug') ?>, <?= __hc('Sep') ?>, <?= __hc('Oct') ?>, <?= __hc('Nov') ?>, <?= __hc('Dec') ?>],
        today: <?= __hc('Today') ?>,
        clear: <?= __hc('Clear') ?>,
        dateFormat: 'mm/dd/yyyy',
        timeFormat: 'hh:ii aa',
        firstDay: 1
    };
</script>