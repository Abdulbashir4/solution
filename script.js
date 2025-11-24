// script.js
function drawer() {
    var sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('active');
}



function basir() {
    const today = new Date().toISOString().split('T')[0]; // আজকের তারিখ YYYY-MM-DD ফরম্যাটে
    window.location.href = `task_view.php?id=05&date=${today}`;
}
function nahid() {
    const today = new Date().toISOString().split('T')[0]; // আজকের তারিখ YYYY-MM-DD ফরম্যাটে
    window.location.href = `task_view.php?id=10&date=${today}`;
}
function all_task() {
    window.location.href = `all_task_view.php`;
}

// function changeDate(offsetDays) {
//     const params = new URLSearchParams(window.location.search);
//     const currentDate = params.get('date') ? new Date(params.get('date')) : new Date();
//     currentDate.setDate(currentDate.getDate() + offsetDays);
//     const newDate = currentDate.toISOString().split('T')[0];
//     window.location.href = `test2.php?employee_id=${employee_id}&id=${id}&date=${newDate}`;
// }


const urlParams = new URLSearchParams(window.location.search);

// URL থেকে date নেওয়া (যদি থাকে)
let currentDate = urlParams.get('date') ? new Date(urlParams.get('date')) : new Date();

// অন্য প্যারামিটার
const employee_id = urlParams.get('employee_id') || 5;
const id = urlParams.get('id') || 10;

function changeDate(days) {
  // তারিখ পরিবর্তন
  currentDate.setDate(currentDate.getDate() + days);

  // নতুন তারিখ ফরম্যাট করা
  const dateStr = currentDate.toISOString().split('T')[0];

  // নতুন URL সেট করা
  const newUrl = `task_view.php?employee_id=${employee_id}&id=${id}&date=${dateStr}`;

  // রিডাইরেক্ট
  window.location.href = newUrl; }