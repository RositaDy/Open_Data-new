var date = new Date();
var d = date.getDate();
var m = date.getMonth();
var y = date.getFullYear();
var initialLocaleCode = 'id';

$('#calendar').fullCalendar({
    header: {
        left: 'today prev,next',
        center: 'title',
        right: ''
    },
    dayNamesShort: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
    buttonText: {
        today: 'Bulan ini'
    },
    editable: true,
    height: 650,
    eventLimit: true,
    events: [
        {
            id: 1,
            title: "Event 1",
            allDay: true,
            start: moment("06/21/2025", "MM/DD/YYYY")
        },
        {
            id: 2,
            title: "Event 2",
            allDay: true,
            start: moment("06/21/2025", "MM/DD/YYYY")
        },
        {
            id: 3,
            title: "Event 3",
            allDay: true,
            start: moment("06/21/2025", "MM/DD/YYYY")
        },
        {
            id: 4,
            title: "Event 4",
            allDay: true,
            start: moment("06/21/2025", "MM/DD/YYYY")
        },
        {
            id: 5,
            title: "Event 5",
            allDay: true,
            start: moment("06/21/2025", "MM/DD/YYYY")
        }
      ]
});