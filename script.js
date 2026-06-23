document.addEventListener('DOMContentLoaded', () => {
    // Navigation
    const navItems = document.querySelectorAll('.nav-item');
    const views = document.querySelectorAll('.view-section');
    
    navItems.forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            const target = item.getAttribute('data-target');
            if (target === 'settings') {
                alert('Settings coming soon!');
                return;
            }
            
            navItems.forEach(nav => nav.classList.remove('active'));
            item.classList.add('active');
            
            views.forEach(view => view.style.display = 'none');
            document.getElementById(`view-${target}`).style.display = 'block';
            
            document.getElementById('page-title').textContent = 
                target.charAt(0).toUpperCase() + target.slice(1);
            
            if(target === 'dashboard') loadDashboard();
            if(target === 'manage') loadDashboard(); // Reload to populate manage list
        });
    });

    // Date display
    const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('current-date').textContent = new Date().toLocaleDateString('en-US', dateOptions);

    // Initial Load
    let currentWeekOffset = 0;
    let habitsData = [];
    let chartInstance = null;

    loadDashboard();

    // Week Navigation
    document.getElementById('prev-week').addEventListener('click', () => {
        currentWeekOffset--;
        renderTracker();
    });
    
    document.getElementById('next-week').addEventListener('click', () => {
        currentWeekOffset++;
        renderTracker();
    });

    function loadDashboard() {
        fetch('api.php?action=get_dashboard')
            .then(res => res.json())
            .then(response => {
                if (response.status === 'success') {
                    habitsData = response.data;
                    renderTracker();
                    renderManageList();
                    updateStats();
                    renderChart();
                }
            });
    }

    function getWeekDates(offset) {
        let curr = new Date(); // get current date
        let first = curr.getDate() - curr.getDay() + 1 + (offset * 7); // First day is the day of the month - the day of the week + 1 (Monday)
        
        let week = [];
        for (let i = 0; i < 7; i++) {
            let next = new Date(curr.getTime());
            next.setDate(first + i);
            week.push(next);
        }
        return week;
    }
    
    function formatDateStr(date) {
        const d = new Date(date);
        let month = '' + (d.getMonth() + 1);
        let day = '' + d.getDate();
        const year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        return [year, month, day].join('-');
    }

    function renderTracker() {
        const weekDates = getWeekDates(currentWeekOffset);
        
        // Update Week Label
        if (currentWeekOffset === 0) {
            document.getElementById('week-label').textContent = 'Current Week';
        } else if (currentWeekOffset === -1) {
            document.getElementById('week-label').textContent = 'Last Week';
        } else {
            document.getElementById('week-label').textContent = `Week ${weekDates[0].toLocaleDateString('en-US', {month:'short', day:'numeric'})} - ${weekDates[6].toLocaleDateString('en-US', {month:'short', day:'numeric'})}`;
        }

        // Render Dates Header
        const datesHeader = document.getElementById('tracker-dates');
        datesHeader.innerHTML = '<th class="habit-col">Habit</th>';
        
        const days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        weekDates.forEach((date, i) => {
            const isToday = date.toDateString() === new Date().toDateString();
            const color = isToday ? 'var(--accent-primary)' : 'var(--text-secondary)';
            datesHeader.innerHTML += `
                <th>
                    <div style="color: ${color}; font-weight: ${isToday ? '700' : '500'}">
                        ${days[i]}<br>
                        <span style="font-size: 1.2rem;">${date.getDate()}</span>
                    </div>
                </th>
            `;
        });

        // Render Habits
        const tbody = document.getElementById('tracker-body');
        tbody.innerHTML = '';
        
        habitsData.forEach(habit => {
            let tr = document.createElement('tr');
            
            // Habit Name Column
            let nameCell = document.createElement('td');
            nameCell.innerHTML = `
                <div class="habit-name-cell">
                    <div class="habit-color-dot" style="background: ${habit.color}"></div>
                    <div>
                        <div style="font-weight: 500">${habit.name}</div>
                        <div class="streak-badge mt-1" style="display: ${habit.current_streak > 0 ? 'inline-flex' : 'none'}">
                            <i class="fa-solid fa-fire"></i> ${habit.current_streak} Day${habit.current_streak > 1 ? 's' : ''}
                        </div>
                    </div>
                </div>
            `;
            tr.appendChild(nameCell);
            
            // Days Columns
            weekDates.forEach(date => {
                let td = document.createElement('td');
                let dateStr = formatDateStr(date);
                let val = habit.logs_this_month[dateStr] || '';
                
                if (habit.type === 'boolean') {
                    let checked = val === '1' ? 'checked' : '';
                    td.innerHTML = `
                        <div class="habit-check-wrapper">
                            <input type="checkbox" class="habit-checkbox" 
                                data-id="${habit.id}" data-date="${dateStr}" ${checked}>
                        </div>
                    `;
                } else {
                    td.innerHTML = `
                        <input type="number" class="habit-input-number" placeholder="-" 
                            data-id="${habit.id}" data-date="${dateStr}" value="${val}">
                    `;
                }
                tr.appendChild(td);
            });
            
            tbody.appendChild(tr);
        });

        attachLogListeners();
    }

    function attachLogListeners() {
        const checkboxes = document.querySelectorAll('.habit-checkbox');
        checkboxes.forEach(cb => {
            cb.addEventListener('change', (e) => {
                logHabit(e.target.dataset.id, e.target.dataset.date, e.target.checked ? '1' : '0');
            });
        });

        const numInputs = document.querySelectorAll('.habit-input-number');
        numInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                logHabit(e.target.dataset.id, e.target.dataset.date, e.target.value);
            });
        });
    }

    function logHabit(habitId, date, value) {
        const formData = new FormData();
        formData.append('habit_id', habitId);
        formData.append('date', date);
        formData.append('value', value);

        fetch('api.php?action=log_habit', {
            method: 'POST',
            body: formData
        }).then(res => res.json())
          .then(data => {
              if (data.status === 'success') {
                  // Reload dashboard to update streaks and charts quietly
                  fetch('api.php?action=get_dashboard')
                    .then(res => res.json())
                    .then(response => {
                        if (response.status === 'success') {
                            habitsData = response.data;
                            updateStats();
                            renderChart();
                        }
                    });
              }
          });
    }

    function updateStats() {
        document.getElementById('active-habits-count').textContent = habitsData.length;
        
        let totalStreaks = 0;
        habitsData.forEach(h => totalStreaks += h.current_streak);
        document.getElementById('total-streaks').textContent = totalStreaks;
        
        // Simple completion rate logic based on today
        let completedToday = 0;
        let todayStr = formatDateStr(new Date());
        
        if (habitsData.length > 0) {
            habitsData.forEach(h => {
                let val = h.logs_this_month[todayStr];
                if (h.type === 'boolean' && val === '1') completedToday++;
                if (h.type === 'number' && parseFloat(val) > 0) completedToday++;
            });
            let rate = Math.round((completedToday / habitsData.length) * 100);
            document.getElementById('completion-rate').textContent = rate + '%';
        }
    }

    function renderManageList() {
        const list = document.getElementById('manage-habits-list');
        list.innerHTML = '';
        
        if (habitsData.length === 0) {
            list.innerHTML = '<p style="color: var(--text-secondary); text-align: center;">No habits found. Add some!</p>';
            return;
        }

        habitsData.forEach(habit => {
            list.innerHTML += `
                <div class="manage-habit-item">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="habit-color-dot" style="background: ${habit.color}"></div>
                        <div>
                            <div style="font-weight: 500">${habit.name}</div>
                            <div style="font-size: 0.8rem; color: var(--text-secondary)">Type: ${habit.type}</div>
                        </div>
                    </div>
                    <div>
                        <button class="btn btn-danger btn-sm" onclick="deleteHabit(${habit.id})">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });
    }

    function renderChart() {
        const ctx = document.getElementById('monthlyChart').getContext('2d');
        
        // Prepare data (last 7 days completions)
        const labels = [];
        const dataCounts = [];
        
        for (let i = 6; i >= 0; i--) {
            let d = new Date();
            d.setDate(d.getDate() - i);
            labels.push(d.toLocaleDateString('en-US', {month: 'short', day: 'numeric'}));
            
            let dStr = formatDateStr(d);
            let count = 0;
            habitsData.forEach(h => {
                let val = h.logs_this_month[dStr];
                if (h.type === 'boolean' && val === '1') count++;
                if (h.type === 'number' && parseFloat(val) > 0) count++;
            });
            dataCounts.push(count);
        }

        if (chartInstance) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Habits Completed',
                    data: dataCounts,
                    backgroundColor: 'rgba(59, 130, 246, 0.5)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 1,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, color: '#94a3b8' },
                        grid: { color: 'rgba(255,255,255,0.05)' }
                    },
                    x: {
                        ticks: { color: '#94a3b8' },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // Modal Logic
    window.openAddModal = () => {
        document.getElementById('add-modal').classList.add('active');
    };
    
    window.closeAddModal = () => {
        document.getElementById('add-modal').classList.remove('active');
        document.getElementById('add-habit-form').reset();
    };

    document.getElementById('add-habit-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('habit-name').value;
        const type = document.getElementById('habit-type').value;
        const color = document.getElementById('habit-color').value;

        const fd = new FormData();
        fd.append('name', name);
        fd.append('type', type);
        fd.append('color', color);

        fetch('api.php?action=add_habit', {
            method: 'POST',
            body: fd
        }).then(res => res.json())
          .then(data => {
              if (data.status === 'success') {
                  closeAddModal();
                  loadDashboard();
              }
          });
    });

    window.deleteHabit = (id) => {
        if (confirm('Are you sure you want to delete this habit? All history will be lost.')) {
            const fd = new FormData();
            fd.append('habit_id', id);
            fetch('api.php?action=delete_habit', {
                method: 'POST',
                body: fd
            }).then(res => res.json())
              .then(data => {
                  if (data.status === 'success') {
                      loadDashboard();
                  }
              });
        }
    };
});
