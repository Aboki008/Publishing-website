<?php include("header.php"); ?>

<style>
    
    .container.py-5 {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        margin-top: 30px;
        margin-bottom: 30px;
        padding: 30px !important;
    }
    
    h1 {
        color: #1E3D2B;
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    h2 {
        color: #1E3D2B;
        font-weight: 600;
        font-size: 1.8rem;
        margin-bottom: 15px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
    
    h3.card-title {
        color: #1E3D2B;
        font-weight: 600;
        font-size: 1.5rem;
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    
    /* Card Styling */
    .card {
        border: none;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin-bottom: 25px;
        background-color: #fff;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }
    
    .card-body {
        padding: 25px;
    }
    
    /* List Styling */
    .list-group-numbered {
        counter-reset: item;
    }
    
    .list-group-item {
        padding: 15px 20px;
        border-left: none;
        border-right: none;
        border-color: #eee;
        margin-bottom: 5px;
        border-radius: 4px !important;
        transition: all 0.3s ease;
    }
    
    .list-group-item:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }
    
    .list-group-item:before {
        content: counter(item) ".";
        counter-increment: item;
        font-weight: bold;
        margin-right: 10px;
        color: #1E3D2B;
    }
    
    .list-unstyled li {
        padding: 8px 0;
        border-bottom: 1px dashed #eee;
        transition: all 0.3s ease;
    }
    
    .list-unstyled li:hover {
        transform: translateX(5px);
    }
    
    /* Link Styling */
    a {
        color: #1E3D2B;
        text-decoration: none;
        transition: color 0.3s ease;
        font-weight: 500;
    }
    
    a:hover {
        color: #0F1F15;
        text-decoration: underline;
    }
    
    /* Contact Icons */
    .fa-phone, .fa-envelope {
        color: #1E3D2B;
        width: 20px;
        text-align: center;
        transition: transform 0.3s ease;
    }
    
    .fa-phone:hover, .fa-envelope:hover {
        transform: scale(1.2);
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        body {
            padding-top: 60px;
        }
        
        h1 {
            font-size: 2rem;
        }
        
        h2 {
            font-size: 1.5rem;
        }
        
        .card-body {
            padding: 15px;
        }
        
        .list-group-item:hover {
            transform: none;
        }
    }
    
    /* Payment Info Highlight */
    .card-text {
        font-size: 1.1rem;
    }
    
    .card-text:has(+ ul) {
        margin-bottom: 15px;
        font-weight: 500;
    }
    
    /* ISSN Styling */
    .text-center.mb-5 {
        font-style: italic;
        color: #5a6d5a;
        font-size: 1.1rem;
    }
    
    /* Sticky Header */
    header {
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        background-color: #fff;
        transition: all 0.3s ease;
    }
    
    /* Smooth scrolling */
    html {
        scroll-behavior: smooth;
    }
</style>

<!-- Main Content Section -->
<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h2 class="text-center mb-4">PLATEAU STATE UNIVERSITY LAW JOURNAL, FACULTY OF LAW</h2>
            <p class="text-center mb-5">ISSN Approved Journal: (ISSN) Hard: 2695-2661; Electronic:…………….</p>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="card-title">About PLASULJ</h3>
                    <p class="card-text">
                        The Plateau State University Law Journal is a flagship journal of the Faculty of Law, 
                        Plateau State University, Bokkos, Plateau State, Nigeria. This is an open access peer 
                        reviewed journal which publishes articles on cutting-edge legal issues and provides a 
                        forum for legal scholars to report research findings for policy making through innovative 
                        and advanced research. All manuscripts are subjected to a double-blind peer review by 
                        academics and experts. The Journal, which is both hard (print) and electronic, publishes 
                        articles on a wide range of contemporary topics, ranging from the perspectives of national 
                        law, comparative law, international law, regional integration, socio-legal to 
                        multidisciplinary legal research.
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="card-title">Subject Category</h3>
                    <p class="card-text">All burning legal issues in all spheres of life.</p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Peer Review Fee</h3>
                            <p class="card-text">N10,000</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body">
                            <h3 class="card-title">Publication Fee</h3>
                            <p class="card-text">N30,000</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="card-title">Publication Guidelines</h3>
                    <ol class="list-group list-group-numbered">
                        <li class="list-group-item">Manuscripts should be prepared in MS Word Format, Times New Roman, 12font for text, 10 font for automatically generated footnotes, single line spacing, with 1.5 page margins.</li>
                        <li class="list-group-item">Manuscripts should be accompanied with an abstract of about 300 words, and 4 to 6 keywords.</li>
                        <li class="list-group-item">Inclusive of footnotes, the word count for articles is a minimum of 7,000 words and a maximum of 10,000 words.</li>
                        <li class="list-group-item">The author's name, designation, affiliation, contact number and email should be provided on the cover page of the manuscript, for correspondence and future references.</li>
                        <li class="list-group-item">Page numbers should be inserted at the bottom (middle) of pages.</li>
                        <li class="list-group-item">The house style for references and citations is the National Association of Law Teachers (NALT) Uniform Format and Citation Guide for Legal Research Writing in Nigeria, soft copy of which is available at <a href="https://sabilaw.org/wp-content/uploads/2022/06/NALT-Guidebook-as-printed-in-2022-1.pdf" target="_blank">NALT Guidebook</a>.</li>
                        <li class="list-group-item">Submissions to the journal must be original, and not already published or under consideration for publication elsewhere.</li>
                        <li class="list-group-item">The final decision on the publication of an article will be made by the Editorial Board.</li>
                        <li class="list-group-item">Articles are to be submitted in soft copy to <a href="mailto:danungmark@plasu.edu.ng">danungmark@plasu.edu.ng</a> on or before 25th August, 2024.</li>
                        <li class="list-group-item">All articles for publication should be submitted to <a href="mailto:plasulj@plasu.edu.ng">plasulj@plasu.edu.ng</a> and accompanied with a nonrefundable peer review fee of N10,000 only.</li>
                        <li class="list-group-item">Accepted articles for publication must be submitted along with a publication fee of N30,000.</li>
                        <li class="list-group-item">Payments should be made to:
                            <ul>
                                <li>Danung Mark Yilkaghan</li>
                                <li>FCMB</li>
                                <li>3488092014</li>
                            </ul>
                        </li>
                    </ol>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h3 class="card-title">Contact Information</h3>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-phone me-2"></i> +2347036153578</li>
                        <li><i class="fas fa-phone me-2"></i> +2347037682760</li>
                        <li><i class="fas fa-phone me-2"></i> +2348035994886</li>
                        <li><i class="fas fa-envelope me-2"></i> <a href="mailto:plasulj@plasu.edu.ng">plasulj@plasu.edu.ng</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>