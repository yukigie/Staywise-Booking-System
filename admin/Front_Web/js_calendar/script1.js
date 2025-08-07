    var calendar;
    var Calendar = FullCalendar.Calendar;
    var events = [];
    $(function() {
        
        if (!!scheds) {
            Object.keys(scheds).map(k => {
                var row = scheds[k]
                events.push({ id: row.id, title: row.status, start: row.start_datetime });
                events.push({ id: row.id, title: row.status, start: row.end_datetime });
            })
        }
        var date = new Date()
        var d = date.getDate(),
            m = date.getMonth(),
            y = date.getFullYear()

        calendar = new Calendar(document.getElementById('calendar'), {
            headerToolbar: {
                left: 'prev,next today',
                right: 'dayGridMonth,dayGridWeek,list',
                center: 'title',
                backgroundColor: 'red',
            },
            selectable: true,
            themeSystem: 'bootstrap',
            //Random default events
            events: events,
            eventClick: function(info) {
                var _details = $('#event-details-modal')
                var id = info.event.id
                if (!!scheds[id]) {
                    _details.find('#title').text(scheds[id].title)
                    _details.find('#description').text(scheds[id].description)
                    _details.find('#first_name').text(scheds[id].first_name)
                    _details.find('#last_name').text(scheds[id].last_name)
                    _details.find('#start').text(scheds[id].sdate)
                    _details.find('#end').text(scheds[id].edate)
                    _details.find('#edit,#delete').attr('data-id', id)
                    _details.modal('show')
                } else {
                    alert("Event is undefined");
                }
            },
            eventDidMount: function(info) {
            // Change event color to red if title is "Pending"
            if (info.event.title === "Pending") {
                info.el.style.backgroundColor = '#E7C50F';
            }
            else if (info.event.title === "Upcoming") {
                info.el.style.backgroundColor = '#2E5F19';
                info.el.style.color = 'white';
            }
            else if (info.event.title === "Declined") {
                info.el.style.backgroundColor = '#6F0909';
                info.el.style.color = 'white';
            }
            // Do Something after events mounted
                },
                editable: true
            });

            calendar.render();

        // Form reset listener
        $('#schedule-form').on('reset', function() {
            $(this).find('input:hidden').val('')
            $(this).find('input:visible').first().focus()
        })

        // Edit Button
        $('#edit').click(function() {
            var id = $(this).attr('data-id')
            if (!!scheds[id]) {
                var _form = $('#schedule-form')
                console.log(String(scheds[id].start_datetime), String(scheds[id].start_datetime).replace(" ", "\\t"))
                _form.find('[name="id"]').val(id)
                _form.find('[name="title"]').val(scheds[id].title)
                _form.find('[name="address"]').val(scheds[id].address)
                _form.find('[name="description"]').val(scheds[id].description)
                _form.find('[name="first_name"]').val(scheds[id].first_name)
                _form.find('[name="last_name"]').val(scheds[id].last_name)
                _form.find('[name="email"]').val(scheds[id].email)
                _form.find('[name="phone"]').val(scheds[id].phone)
                _form.find('[name="start_datetime"]').val(String(scheds[id].start_datetime).replace(" ", "T"))
                _form.find('[name="end_datetime"]').val(String(scheds[id].end_datetime).replace(" ", "T"))
                $('#event-details-modal').modal('hide')
                _form.find('[name="title"]').focus()
            } else {
                alert("Event is undefined");
            }
        })

        // Delete Button / Deleting an Event
        $('#delete').click(function() {
            var id = $(this).attr('data-id')
            if (!!scheds[id]) {
                var _conf = confirm("Are you sure to delete this scheduled event?");
                if (_conf === true) {
                    location.href = "./delete_schedule.php?id=" + id;
                }
            } else {
                alert("Event is undefined");
            }
        })
    })