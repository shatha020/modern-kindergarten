 <style>
   
        .activity-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            margin-bottom: 20px;
            height: 100%;
        }

        .activity-card:hover {
            transform: translateY(-5px);
        }

        .activity-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }

        .modal-activity-icon {
            width: 80px;
            
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            background: #f8f9fa;
        }

        .features-list {
            list-style: none;
            padding: 0;
        }

        .features-list li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .features-list li i {
            margin-right: 10px;
            color: #198754;
        }
        
    </style>

    <!-- Activities Grid -->
    <div class="container py-5" id="activities">
        <h2 class="text-center mb-4">Kindergarten Activities</h2>
        <div class="row g-4">
            <!-- Art & Crafts -->
            <div class="col-md-4">
                <div class="activity-card bg-white p-4">
                    <div class="activity-icon bg-light">
                        <i class="fas fa-palette fa-2x text-primary"></i>
                    </div>
                    <h4>Art & Crafts</h4>
                    <p>Creative Activity</p>
                    <p class="text-muted">Children learn drawing, coloring, and creative expression...</p>
                    <button class="btn btn-primary" onclick="showActivityDetails('art')">
                        View Details
                    </button>
                </div>
            </div>

            <!-- Music & Dance -->
            <div class="col-md-4">
                <div class="activity-card bg-white p-4">
                    <div class="activity-icon bg-light">
                        <i class="fas fa-music fa-2x text-danger"></i>
                    </div>
                    <h4>Music & Dance</h4>
                    <p>Performing Arts</p>
                    <p class="text-muted">Children enjoy singing, dancing, and learning about music...</p>
                    <button class="btn btn-primary" onclick="showActivityDetails('music')">
                        View Details
                    </button>
                </div>
            </div>

            <!-- Story Time -->
            <div class="col-md-4">
                <div class="activity-card bg-white p-4">
                    <div class="activity-icon bg-light">
                        <i class="fas fa-book-reader fa-2x text-success"></i>
                    </div>
                    <h4>Story Time</h4>
                    <p>Educational Activity</p>
                    <p class="text-muted">Interactive storytelling and reading activities...</p>
                    <button class="btn btn-primary" onclick="showActivityDetails('story')">
                        View Details
                    </button>
                </div>
            </div>

            <!-- Sports & Games -->
            <div class="col-md-4">
                <div class="activity-card bg-white p-4">
                    <div class="activity-icon bg-light">
                        <i class="fas fa-football-ball fa-2x text-warning"></i>
                    </div>
                    <h4>Sports & Games</h4>
                    <p>Physical Activity</p>
                    <p class="text-muted">Fun physical activities and team sports...</p>
                    <button class="btn btn-primary" onclick="showActivityDetails('sports')">
                        View Details
                    </button>
                </div>
            </div>

            <!-- Learning Games -->
            <div class="col-md-4">
                <div class="activity-card bg-white p-4">
                    <div class="activity-icon bg-light">
                        <i class="fas fa-puzzle-piece fa-2x text-info"></i>
                    </div>
                    <h4>Learning Games</h4>
                    <p>Educational Games</p>
                    <p class="text-muted">Interactive learning through educational games...</p>
                    <button class="btn btn-primary" onclick="showActivityDetails('learning')">
                        View Details
                    </button>
                </div>
            </div>

            <!-- Science Discovery -->
            <div class="col-md-4">
                <div class="activity-card bg-white p-4">
                    <div class="activity-icon bg-light">
                        <i class="fas fa-microscope fa-2x text-purple"></i>
                    </div>
                    <h4>Science Discovery</h4>
                    <p>Scientific Exploration</p>
                    <p class="text-muted">Hands-on science experiments and discovery...</p>
                    <button class="btn btn-primary" onclick="showActivityDetails('science')">
                        View Details
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Details Modal -->
    <div class="modal fade" id="activityModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Activity details data
        const activities = {
            art: {
                title: "Details Art & Crafts",
                icon: "palette",
                iconColor: "primary",
                description: "Creative Activity for Artistic Development",
                features: [
                    "Fine motor skills development",
                    "Creative expression",
                    "Color recognition",
                    "Imagination enhancement",
                    "Hand-eye coordination",
                    "Arts and crafts techniques"
                ],
                schedule: [
                    { day: "Monday", time: "9:00 - 10:30 AM" },
                    { day: "Wednesday", time: "9:00 - 10:30 AM" }
                ],
                ageGroup: "4-6 years",
                fullDescription: "Children learn drawing, coloring, and creative expression through various art materials. This activity helps develop fine motor skills and imagination through hands-on creative projects. Materials include paint, crayons, clay, and craft supplies."
            },
            music: {
                title: "Details Music & Dance",
                icon: "music",
                iconColor: "danger",
                description: "Performing Arts Activity",
                features: [
                    "Rhythm development",
                    "Motor coordination",
                    "Musical instrument introduction",
                    "Self-expression",
                    "Basic choreography",
                    "Voice training"
                ],
                schedule: [
                    { day: "Tuesday", time: "10:00 - 11:30 AM" },
                    { day: "Thursday", time: "10:00 - 11:30 AM" }
                ],
                ageGroup: "3-6 years",
                fullDescription: "Children enjoy singing, dancing, and learning about different musical instruments. This activity enhances rhythm, coordination, and self-expression through musical engagement. Includes basic instrument playing and dance routines."
            },
            story: {
                title: "Details Story Time",
                icon: "book-reader",
                iconColor: "success",
                description: "Educational Activity",
                features: [
                    "Language development",
                    "Listening skills",
                    "Vocabulary enhancement",
                    "Imagination building",
                    "Reading comprehension",
                    "Interactive storytelling"
                ],
                schedule: [
                    { day: "Monday", time: "11:00 - 12:00 PM" },
                    { day: "Friday", time: "11:00 - 12:00 PM" }
                ],
                ageGroup: "3-6 years",
                fullDescription: "Interactive storytelling sessions that develop listening skills and reading comprehension. Children engage with stories through questions, role-play, and creative activities related to the stories."
            },
            sports: {
                title: "Details Sports & Games",
                icon: "football-ball",
                iconColor: "warning",
                description: "Physical Activity Program",
                features: [
                    "Physical coordination",
                    "Team building skills",
                    "Basic sports skills",
                    "Motor development",
                    "Social interaction",
                    "Healthy competition"
                ],
                schedule: [
                    { day: "Tuesday", time: "9:00 - 10:30 AM" },
                    { day: "Thursday", time: "9:00 - 10:30 AM" }
                ],
                ageGroup: "4-6 years",
                fullDescription: "Engaging physical activities and team sports designed for young children. Focus on developing coordination, teamwork, and basic sports skills through fun games and exercises."
            },
            learning: {
                title: "Details Learning Games",
                icon: "puzzle-piece",
                iconColor: "info",
                description: "Educational Gaming Activity",
                features: [
                    "Problem-solving skills",
                    "Basic mathematics",
                    "Letter recognition",
                    "Memory development",
                    "Logical thinking",
                    "Pattern recognition"
                ],
                schedule: [
                    { day: "Wednesday", time: "10:00 - 11:30 AM" },
                    { day: "Friday", time: "10:00 - 11:30 AM" }
                ],
                ageGroup: "3-6 years",
                fullDescription: "Educational games that make learning fun and interactive. Children develop cognitive skills through puzzles, board games, and educational toys designed for early learning."
            },
            science: {
                title: "Details Science Discovery",
                icon: "microscope",
                iconColor: "purple",
                description: "Scientific Exploration Program",
                features: [
                    "Basic scientific concepts",
                    "Observation skills",
                    "Experimental thinking",
                    "Nature exploration",
                    "Cause and effect learning",
                    "Environmental awareness"
                ],
                schedule: [
                    { day: "Monday", time: "2:00 - 3:30 PM" },
                    { day: "Wednesday", time: "2:00 - 3:30 PM" }
                ],
                ageGroup: "4-6 years",
                fullDescription: "Hands-on science experiments and nature exploration activities. Children learn basic scientific concepts through fun experiments, nature walks, and interactive demonstrations."
            }
        };

        const modal = new bootstrap.Modal(document.getElementById('activityModal'));

        function showActivityDetails(activityId) {
            const activity = activities[activityId];
            const modalTitle = document.querySelector('.modal-title');
            const modalBody = document.querySelector('.modal-body');

            modalTitle.textContent = activity.title;

            modalBody.innerHTML = `
                <div class="text-center mb-4">
                    <div class="modal-activity-icon">
                        <i class="fas fa-${activity.icon} fa-2x text-${activity.iconColor}"></i>
                    </div>
                    <p class="text-muted">${activity.description}</p>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-star text-warning"></i> Activity Features</h5>
                        <ul class="features-list">
                            ${activity.features.map(feature => 
                                `<li><i class="fas fa-check-circle"></i> ${feature}</li>`
                            ).join('')}
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-clock text-info"></i> Schedule</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${activity.schedule.map(slot => 
                                        `<tr><td>${slot.day}</td><td>${slot.time}</td></tr>`
                                    ).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-4 mt-4">
                    <h5><i class="fas fa-info-circle text-primary"></i> Additional Information</h5>
                    <p>${activity.fullDescription}</p>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            <i class="fas fa-users"></i> Suitable Age: ${activity.ageGroup}
                        </div>
                        <button class="btn btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Register Now
                        </button>
                    </div>
                </div>
            `;

            modal.show();
        }
    </script>

