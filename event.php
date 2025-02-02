<?php
include 'query/auth.php';
include 'database.php';
include 'layouts/header.php';
include 'layouts/navbar.php';
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <!-- <title>HTML5/JavaScript Calendar with Day/Week/Month Views (PHP, MySQL)</title> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style type="text/css">
        p,
        body,
        td,
        input,
        select,
        button {
            font-family: -apple-system, system-ui, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            font-size: 14px;
        }

        body {
            padding: 0px;
            margin: 0px;
            background-color: #ffffff;
        }

        a {
            color: #1155a3;
        }

        .space {
            margin: 10px 0px 10px 0px;
        }

        .header {
            background: #003267;
            background: linear-gradient(to right, #011329 0%, #00639e 44%, #011329 100%);
            padding: 20px 10px;
            color: white;
            box-shadow: 0px 0px 10px 5px rgba(0, 0, 0, 0.75);
        }

        .header a {
            color: white;
        }

        .header h1 a {
            text-decoration: none;
        }

        .header h1 {
            padding: 0px;
            margin: 0px;
        }

        .main {
            padding: 10px;
            margin-top: 10px;
        }
    </style>

    <style>
        .toolbar {
            margin-bottom: 10px;
        }

        .toolbar-item a {
            background-color: #0d6efd;
            border: 1px solid #c0c0c0;
            color: #eee;
            padding: 8px 0px;
            width: 80px;
            border-radius: 2px;
            cursor: pointer;
            display: inline-block;
            text-align: center;
            text-decoration: none;
        }

        .toolbar-item a.selected-button {
            background-color: #0d6efd;
            color: #eee;
        }

        /* context menu icons */
        .icon:before {
            position: absolute;
            margin-left: 0px;
            margin-top: 3px;
            width: 14px;
            height: 14px;
            content: '';
        }

        .icon-blue:before {
            background-color: #3d85c6;
        }

        .icon-green:before {
            background-color: #6aa84f;
        }

        .icon-orange:before {
            background-color: #e69138;
        }

        .icon-red:before {
            background-color: #cc4125;
        }

        /* active areas */
        .area-menu-icon {
            background-color: #eee;
            box-sizing: border-box;
            border-radius: 10px;
            opacity: 0.7;
            color: white;
            display: flex;
            justify-content: center;
            font-size: 14px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>

    <!-- DayPilot library -->
    <script src="calendar/js/daypilot/daypilot-all.min.js"></script>
</head>

<body>


    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h3 class="fw-bold mb-3">Category Calendar</h3>
                <ul class="breadcrumbs mb-3">
                    <li class="nav-home">
                        <a href="#">
                            <i class="icon-home"></i>
                        </a>
                    </li>
                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Calendar</a>
                    </li>
                    <li class="separator">
                        <i class="icon-arrow-right"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Calendar</a>
                    </li>
                </ul>
            </div>
            <?php
        // echo '<pre>';
        // var_dump($_SESSION);
        // echo '</pre>';
        ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Request Management</h4>
                            <div class="toolbar buttons">
                                <span class="toolbar-item nav-link active"><a id="buttonDay" href="#">Day</a></span>
                                <span class="toolbar-item nav-link active"><a id="buttonWeek" href="#">Week</a></span>
                                <span class="toolbar-item nav-link active"><a id="buttonMonth" href="#">Month</a></span>
                            </div>
                        </div>
                        <div class="main">
                            <div style="display:flex">
                                <div style="">
                                    <div id="nav"></div>
                                </div>
                                <div style="flex-grow: 1; margin-left: 10px;">

                                    <div id="dpDay"></div>
                                    <div id="dpWeek"></div>
                                    <div id="dpMonth"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <script type="text/javascript">
            const nav = new DayPilot.Navigator("nav");
            nav.showMonths = 2;
            nav.skipMonths = 2;
            nav.init();

            const day = new DayPilot.Calendar("dpDay");
            day.viewType = "Day";
            configureCalendar(day);
            day.init();

            const week = new DayPilot.Calendar("dpWeek");
            week.viewType = "Week";
            configureCalendar(week);
            week.init();

            const month = new DayPilot.Month("dpMonth");
            configureCalendar(month);
            month.init();

            function configureCalendar(dp) {
                dp.contextMenu = new DayPilot.Menu({
                    items: [{
                            text: "Delete",
                            onClick: async args => {
                                var params = {
                                    id: args.source.id(),
                                };
                                await DayPilot.Http.post("calendar/calendar_delete.php", params);
                                dp.events.remove(params.id);
                                console.log("Deleted");
                            }
                        },
                        {
                            text: "-"
                        },
                        {
                            text: "Blue",
                            icon: "icon icon-blue",
                            color: "#3d85c6",
                            onClick: args => {
                                updateColor(args.source, args.item.color);
                            }
                        },
                        {
                            text: "Green",
                            icon: "icon icon-green",
                            color: "#6aa84f",
                            onClick: args => {
                                updateColor(args.source, args.item.color);
                            }
                        },
                        {
                            text: "Orange",
                            icon: "icon icon-orange",
                            color: "#e69138",
                            onClick: args => {
                                updateColor(args.source, args.item.color);
                            }
                        },
                        {
                            text: "Red",
                            icon: "icon icon-red",
                            color: "#cc4125",
                            onClick: args => {
                                updateColor(args.source, args.item.color);
                            }
                        }
                    ]
                });


                // dp.onBeforeEventRender = args => {
                //   if (!args.data.backColor) {
                //     args.data.backColor = "#6aa84f";
                //   }
                //   args.data.borderColor = "darker";
                //   args.data.fontColor = "#fff";
                //   args.data.barHidden = true;

                //   args.data.areas = [
                //     {
                //       right: 2,
                //       top: 2,
                //       width: 20,
                //       height: 20,
                //       html: "&equiv;",
                //       action: "ContextMenu",
                //       cssClass: "area-menu-icon",
                //       visibility: "Hover"
                //     }
                //   ];
                // };


                dp.onBeforeEventRender = args => {
                    // Set the default background color if not provided
                    if (!args.data.backColor) {
                        args.data.backColor = "#6aa84f";
                    }

                    args.data.borderColor = "darker";
                    args.data.fontColor = "#fff";
                    args.data.barHidden = true;

                    // Display the event with name, location, and description
                    args.data.html = `
                    <b>${args.data.text}</b><br>
                    Location: ${args.data.location || 'N/A'}</b><br>
                    Description: ${args.data.description || 'N/A'}<br>
                    `;
                
                    // Active areas for the event menu
                    args.data.areas = [{
                        right: 2,
                        top: 2,
                        width: 20,
                        height: 20,
                        html: "&equiv;",
                        action: "ContextMenu",
                        cssClass: "area-menu-icon",
                        visibility: "Hover"
                    }];
                };


                dp.onEventMoved = async args => {
                    const params = {
                        id: args.e.id(),
                        newStart: args.newStart,
                        newEnd: args.newEnd
                    };
                    await DayPilot.Http.post("calendar/calendar_move.php", params);
                    console.log("Moved.");
                };

                dp.onEventResized = async args => {
                    const params = {
                        id: args.e.id(),
                        newStart: args.newStart,
                        newEnd: args.newEnd
                    };
                    await DayPilot.Http.post("calendar/calendar_move.php", params);
                    console.log("Resized.");
                };

                // dp.onTimeRangeSelected = async args => {

                //   const form = [
                //     { name: "Name", id: "text" },
                //     { name: "Start", id: "start", dateFormat: "MMMM d, yyyy h:mm tt", disabled: true },
                //     { name: "End", id: "end", dateFormat: "MMMM d, yyyy h:mm tt", disabled: true },
                //   ];

                //   const data = {
                //     start: args.start,
                //     end: args.end,
                //     text: "Event"
                //   };

                //   const dp = switcher.active.control;

                //   const modal = await DayPilot.Modal.form(form, data);
                //   dp.clearSelection();

                //   if (modal.canceled) {
                //     return;
                //   }

                //   const { data: result } = await DayPilot.Http.post("calendar/calendar_create.php", modal.result);

                //   dp.events.add({
                //     start: data.start,
                //     end: data.end,
                //     id: result.id,
                //     text: data.text
                //   });

                // };

                dp.onTimeRangeSelected = async args => {
                    const {
                        value: formValues
                    } = await Swal.fire({

                        title: 'Create Event',
                        html: `
      <div>
        <input id="swal-input1" class="form-control" placeholder="Event Name" required>
        <input id="swal-input2" class="form-control" placeholder="Location" required>
        <input id="swal-input3" class="form-control" placeholder="Description">
        <input id="swal-input4" class="form-control" value="${args.start.toLocaleString()}" disabled>
        <input id="swal-input5" class="form-control" value="${args.end.toLocaleString()}" disabled>
      </div>
    `,
                        focusConfirm: false,
                        preConfirm: () => {
                            const eventName = document.getElementById('swal-input1').value;
                            const location = document.getElementById('swal-input2').value;

                            if (!eventName || !location) {
                                Swal.showValidationMessage(`.`);
                            }

                            return [eventName, location, document.getElementById('swal-input3').value]; // Include description
                        },
                        showCancelButton: true,
                        confirmButtonText: 'OK',
                        cancelButtonText: 'Cancel',
                    });

                    if (formValues) {
                        const [eventName, location, description] = formValues;

                        const data = {
                            start: args.start,
                            end: args.end,
                            text: eventName,
                            location: location,
                            description: description,
                        };

                        const result = await DayPilot.Http.post("calendar/calendar_create.php", data);

                        dp.events.add({
                            start: data.start,
                            end: data.end,
                            id: result.data.id,
                            text: data.text,
                            location: data.location,
                            description: data.description,
                            start: data.start,
                            end: data.end,
                        });
                    }
                };

                dp.onEventClick = async args => {
                    const {
                        text,
                        location,
                        description,
                        start,
                        end
                    } = args.e.data;

                    // Create the content for SweetAlert
                    const eventText = text || 'N/A'; // Default to N/A if empty
                    const eventLocation = location || 'N/A'; // Default to N/A if empty
                    const eventDescription = description || 'N/A'; // Default to N/A if empty
                    const eventStart = start || 'N/A'; // Default to N/A if empty
                    const eventEnd = end || 'N/A'; // Default to N/A if empty

                    await Swal.fire({
                        title: 'Event Details',
                        html: `
      <div>
        <strong>Event:</strong> ${eventText}<br>
        <strong>Location:</strong> ${eventLocation}<br>
        <strong>Description:</strong> ${eventDescription}<br>
        <strong>Location:</strong> ${eventStart}<br>
        <strong>Description:</strong> ${eventEnd}<br>
      </div>
    `,
                        icon: 'info',
                        confirmButtonText: 'OK'
                    });
                };
            }

            const switcher = new DayPilot.Switcher({
                triggers: [{
                        id: "buttonDay",
                        view: day
                    },
                    {
                        id: "buttonWeek",
                        view: week
                    },
                    {
                        id: "buttonMonth",
                        view: month
                    }
                ],
                navigator: nav,
                selectedClass: "selected-button",
                onChanged: args => {
                    console.log("onChanged fired");
                    switcher.events.load("calendar/calendar_events.php");
                }
            });

            switcher.select("buttonWeek");

            async function updateColor(e, color) {
                const params = {
                    id: e.data.id,
                    color: color
                };

                await DayPilot.Http.post("calendar/calendar_color.php", params);
                const dp = switcher.active.control;
                e.data.backColor = color;
                dp.events.update(e);
                console.log("Color updated");
            }
        </script>

</body>

</html>



<?php
include 'layouts/footer.php';
include 'layouts/script.php';
?>