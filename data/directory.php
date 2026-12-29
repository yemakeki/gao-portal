<?php
// Church leadership cards. Volunteers: edit names, roles, and descriptions here.
// To add a photo, put the file in public/assets/images/pastoral staff/ or
// public/assets/images/church board members/ and set 'image' accordingly.
// Leave 'image' empty for an initial frame.
// Add 'description' to make a card flip with role details on the back.

return [
    'pastors' => [
        [
            'name' => 'Azer Bosito', 'role' => 'Church Pastor', 'image' => 'assets/images/pastoral staff/Azer Bosito.png',
            'description' => 'Leads the church family in worship, preaching, and spiritual direction, and oversees the ministry team.',
        ],
        [
            'name' => 'Rogel Jimenez', 'role' => 'Head Elder', 'image' => 'assets/images/pastoral staff/Rogel Jimenez.png',
            'description' => 'Supports the pastor in spiritual leadership, visitation, and the day-to-day shepherding of members; also serves as PARL and Trust representative.',
        ],
        [
            'name' => 'Sheri Mae Fornal', 'role' => 'Church Clerk', 'image' => 'assets/images/pastoral staff/Sherimae Fornal.png',
            'description' => 'Maintains church membership records, board minutes, and official correspondence.',
        ],
        [
            'name' => 'Arnold Cajucom', 'role' => 'Head Deacon', 'image' => 'assets/images/pastoral staff/Arnold Cajucom.png',
            'description' => 'Coordinates care for the church facilities, worship service logistics, and assistance to members in need.',
        ],
        [
            'name' => 'Estraelita Obejero', 'role' => 'Head Deaconess', 'image' => 'assets/images/pastoral staff/Estraelita Obejero.png',
            'description' => 'Leads hospitality, communion preparation, and compassionate care for women and families.',
        ],
        [
            'name' => 'Ryan Fabriag', 'role' => 'Family Ministry Head', 'image' => 'assets/images/pastoral staff/Ryan Fabriag.png',
            'description' => 'Supports parents, couples, and families with encouragement, resources, and fellowship.',
        ],
        [
            'name' => 'Marc Magbatas', 'role' => 'Personal Ministry Head', 'image' => 'assets/images/pastoral staff/Marc Magbatas.png',
            'description' => 'Equips members to share the gospel through Bible studies, visitation, and community outreach.',
        ],
        [
            'name' => 'Mary Grace Jimenez', 'role' => 'Sabbath School Head', 'image' => 'assets/images/pastoral staff/Mary Grace Jimenez.png',
            'description' => 'Oversees weekly Sabbath School programs, Bible study classes, and mission emphasis.',
        ],
        [
            'name' => 'Williane Fornal', 'role' => 'Adventist Youth Leader', 'image' => 'assets/images/pastoral staff/Williane Fornal.png',
            'description' => 'Walks alongside young people as they grow in faith, friendship, worship, and service.',
        ],
        [
            'name' => 'Raymond Sabio', 'role' => 'Communication Head', 'image' => 'assets/images/pastoral staff/Raymond Sabio.png',
            'description' => 'Manages church announcements, digital media, livestreams, and community communications.',
        ],
        [
            'name' => 'Mariem Manato', 'role' => 'Music Ministry', 'image' => 'assets/images/pastoral staff/Mariem Manato.png',
            'description' => 'Guides worship planning, choirs, and musical groups that lead the congregation in praise.',
        ],
        [
            'name' => 'Larnie Resultay', 'role' => 'CAES Principal', 'image' => 'assets/images/pastoral staff/Larnie Resultay.png',
            'description' => 'Leads school administration, Christian education, and the spiritual and academic growth of students.',
        ],
    ],

    // The "Associate Elders" heading already names their role, so 'role' is left blank
    // except for Arnold Tagnipez, who also serves as Stewardship.
    'associate_elders' => [
        ['name' => 'Atty. Asher Cajucom', 'role' => '', 'image' => 'assets/images/church board members/Asher Cajucom.png',
         'description' => 'Serves as an associate elder, supporting spiritual leadership, pastoral care, and the oversight of the church family.'],
        ['name' => 'Sonny Domanias', 'role' => '', 'image' => 'assets/images/church board members/Sonny Domanais.png',
         'description' => 'Serves as an associate elder, helping shepherd members and assist in worship, visitation, and church service.'],
        ['name' => 'Jezreel Custodio', 'role' => '', 'image' => 'assets/images/church board members/Jezreel Custodio.png',
         'description' => 'Serves as an associate elder, supporting prayer, visitation, and the spiritual care of members.'],
        ['name' => 'Henry R. Batuigas', 'role' => '', 'image' => 'assets/images/church board members/Henry Batuigas.png',
         'description' => 'Serves as an associate elder, assisting with pastoral care, fellowship, and church outreach.'],
        ['name' => 'Felix Malunes', 'role' => '', 'image' => 'assets/images/church board members/Felix Malunes.png',
         'description' => 'Serves as an associate elder, helping care for members and support the church in worship and service.'],
        ['name' => 'Arnold Tagnipez', 'role' => 'Stewardship', 'image' => 'assets/images/church board members/Arnold Tagnipez.png',
         'description' => 'Serves as an associate elder and Stewardship leader, caring for the church family and encouraging faithful stewardship.'],
        ['name' => 'Willard Fornal', 'role' => '', 'image' => 'assets/images/church board members/Willard Fornal.png',
         'description' => 'Serves as an associate elder, supporting visitation, prayer, and the day-to-day shepherding of members.'],
        ['name' => 'Dexter Rodelas', 'role' => '', 'image' => 'assets/images/church board members/Dexter Rodelas.png',
         'description' => 'Serves as an associate elder, helping nurture members and assist in the church’s ministry and outreach.'],
    ],

    // Roles and descriptions below belong to the "Church Board Members" group.
    'board_members' => [
        ['name' => 'Lina Daguman', 'role' => 'Church Treasurer', 'image' => 'assets/images/church board members/Lina Daguman.png',
         'description' => 'Oversees church finances, tithes and offerings, and faithful stewardship of ministry resources.'],
        ['name' => 'Marife Reyes', 'role' => "Children's Ministry Head", 'image' => 'assets/images/church board members/Marife Reyes.png',
         'description' => 'Leads children’s programs, Sabbath School classes, and welcoming care for the youngest members.'],
        ['name' => 'Robert Valenzuela', 'role' => 'Personal Ministry Associate', 'image' => 'assets/images/church board members/Robert Valenzuela.png',
         'description' => 'Assists with visitation, Bible studies, and equipping members to share the gospel.'],
        ['name' => 'Enoch Mulato', 'role' => 'Adventist Community Service', 'image' => 'assets/images/church board members/Enoch Mulato.png',
         'description' => 'Coordinates community service projects and care for neighbors in need.'],
        ['name' => 'Mario Carayo', 'role' => 'Environmental Coordinator', 'image' => 'assets/images/church board members/Mario Carayo.png',
         'description' => 'Cares for the church grounds and promotes environmental stewardship.'],
        ['name' => 'Marvin Cericon', 'role' => 'Adventist Men', 'image' => 'assets/images/church board members/Marvin Cericon.png',
         'description' => 'Leads the Adventist Men’s ministry in fellowship, service, and spiritual growth.'],
        ['name' => 'Magdalina Carayo', 'role' => 'Dorcas', 'image' => 'assets/images/church board members/Magdalina Carayo.png',
         'description' => 'Supports the Dorcas ministry in compassionate care, benevolence, and service to families.'],
        ['name' => 'Elsie Domanias', 'role' => "Women's Ministry", 'image' => 'assets/images/church board members/Elsie Domanais.png',
         'description' => 'Nurtures women through fellowship, prayer, encouragement, and service.'],
        ['name' => 'Cyreli Geniblazo', 'role' => 'Health', 'image' => 'assets/images/church board members/Cyreli Geniblazo.png',
         'description' => 'Promotes health education, wellness, and caring support for the church family.'],
        ['name' => 'Elena Abalorio', 'role' => 'Literature and Evangelism Sponsor', 'image' => 'assets/images/church board members/Elena Abalorio.png',
         'description' => 'Supports literature distribution, Bible study resources, and evangelism efforts.'],
        ['name' => 'Annabelle Cabili', 'role' => 'Spirit of Prophecy Leader', 'image' => 'assets/images/church board members/Annabelle Cabili.png',
         'description' => 'Guides study of the Spirit of Prophecy and encourages deeper engagement with Scripture.'],
        ['name' => 'Loida Cuevas', 'role' => 'Congregation Representative', 'image' => 'assets/images/church board members/Loida Bigcas.png',
         'description' => 'Represents the congregation’s voice in board discussions and church planning.'],
    ],
];