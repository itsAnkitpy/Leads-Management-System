<?php $__env->startComponent('mail::message'); ?>




<?php $__env->startComponent('mail::panel'); ?>
![Leads Check Logo](<?php echo new \Illuminate\Support\EncodedHtmlString(asset('images/lc.png')); ?>)
<?php echo $__env->renderComponent(); ?>


<?php echo $body; ?>



Best regards,<br>
<?php echo new \Illuminate\Support\EncodedHtmlString($client->name); ?> Marketing Team<br>
Contact: <?php echo new \Illuminate\Support\EncodedHtmlString($client->phone); ?>

<?php echo $__env->renderComponent(); ?><?php /**PATH /Users/apple/projects/leadcheck-modern/resources/views/emails/generic.blade.php ENDPATH**/ ?>