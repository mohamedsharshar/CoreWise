<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meeting Scheduled</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f7fb;
            margin: 0;
            padding: 24px;
            color: #1f2937;
        }

        .container {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .header {
            background: #0f766e;
            color: #ffffff;
            padding: 24px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .body {
            padding: 24px;
        }

        .description {
            margin: 0 0 18px;
            line-height: 1.6;
            color: #374151;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
        }

        .details th,
        .details td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }

        .details th {
            width: 180px;
            background: #f9fafb;
            font-weight: 600;
            color: #111827;
        }

        .details tr:last-child th,
        .details tr:last-child td {
            border-bottom: none;
        }

        .cta {
            display: inline-block;
            background: #0f766e;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 8px;
        }

        .footer {
            padding: 16px 24px 24px;
            font-size: 12px;
            color: #6b7280;
        }

        .mono {
            font-family: Consolas, monospace;
            word-break: break-all;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>New Meeting Scheduled</h1>
    </div>

    <div class="body">
        <p class="description">
            Hello <?php echo e($recipient?->name ?? 'there'); ?>,
            a new meeting has been added to the calendar. Here are the details:
        </p>

        <table class="details" role="presentation">
            <tr>
                <th>Meeting</th>
                <td><?php echo e($event->title); ?></td>
            </tr>
            <tr>
                <th>Date</th>
                <td><?php echo e(\Carbon\Carbon::parse($event->date)->format('Y-m-d')); ?></td>
            </tr>
            <tr>
                <th>Time</th>
                <td>
                    <?php echo e(\Carbon\Carbon::parse($event->start_time)->format('h:i A')); ?> -
                    <?php echo e(\Carbon\Carbon::parse($event->end_time)->format('h:i A')); ?>

                </td>
            </tr>
            <tr>
                <th>Type</th>
                <td><?php echo e($event->type ?: 'MEETING'); ?></td>
            </tr>
            <tr>
                <th>Organizer</th>
                <td><?php echo e($creator->name); ?></td>
            </tr>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->description): ?>
                <tr>
                    <th>Description</th>
                    <td><?php echo e($event->description); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($event->is_online && $event->meeting_link): ?>
                <tr>
                    <th>Meeting Link</th>
                    <td>
                        <a class="mono" href="<?php echo e($event->meeting_link); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo e($event->meeting_link); ?>

                        </a>
                    </td>
                </tr>
            <?php elseif($event->location): ?>
                <tr>
                    <th>Location</th>
                    <td><?php echo e($event->location); ?></td>
                </tr>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </table>

        <a href="<?php echo e($calendarLink); ?>" class="cta">Open Calendar</a>
    </div>

    <div class="footer">
        This is an automated notification from HR Genie.
    </div>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\HR-Genie\web\resources\views/emails/meeting-scheduled.blade.php ENDPATH**/ ?>