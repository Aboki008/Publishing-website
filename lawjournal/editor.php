<?php include("header.php"); ?>

<style>
    .container.editorial-board {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        margin: 30px auto;
        padding: 30px;
        max-width: 900px;
    }
    
    .editorial-header {
        color: #1E3D2B;
        font-weight: 700;
        font-size: 2.2rem;
        margin-bottom: 30px;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        border-bottom: 2px solid #1E3D2B;
        padding-bottom: 10px;
    }
    
    .board-section {
        margin-bottom: 30px;
    }
    
    .section-title {
        color: #1E3D2B;
        font-weight: 600;
        font-size: 1.5rem;
        margin-bottom: 15px;
        padding-bottom: 5px;
        border-bottom: 1px solid #eee;
    }
    
    .member-card {
        background-color: #fff;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border-left: 3px solid #1E3D2B;
    }
    
    .member-card:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .member-name {
        color: #1E3D2B;
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 5px;
    }
    
    .member-title {
        color: #5a6d5a;
        font-style: italic;
        font-size: 0.95rem;
    }
    
    .member-role {
        display: inline-block;
        background-color: #f0f4f1;
        color: #1E3D2B;
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 0.85rem;
        margin-top: 5px;
    }
    
    .advisory-board {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 15px;
    }
    
    @media (max-width: 768px) {
        .container.editorial-board {
            padding: 20px;
        }
        
        .editorial-header {
            font-size: 1.8rem;
        }
        
        .advisory-board {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container editorial-board">
    <h1 class="editorial-header">Editorial Board</h1>
    
    <div class="board-section">
        <h2 class="section-title">Editorial Team</h2>
        
        <div class="member-card">
            <div class="member-name">Dr. Mark Yilkaghan Danung</div>
            <div class="member-title">Editor-in-Chief, Dean, Faculty of Law, Plateau State University, Bokkos</div>
        </div>
        
        <div class="member-card">
            <div class="member-name">Prof. A.Okoh. Alubo, SAN</div>
            <div class="member-title">Editor</div>
        </div>
    </div>
    
    <div class="board-section">
        <h2 class="section-title">Members</h2>
        
        <div class="member-card">
            <div class="member-name">Nankwat Samuel Kwotbok</div>
            <div class="member-role">Editorial Secretary</div>
        </div>
        
        <div class="member-card">
            <div class="member-name">Joseph Renkat</div>
            <div class="member-role">Marketing Manager</div>
        </div>
        
        <div class="member-card">
            <div class="member-name">Paul Yohanna Izam</div>
            <div class="member-role">Member</div>
        </div>
        
        <div class="member-card">
            <div class="member-name">Yoummi Emmanuella Mamgin</div>
            <div class="member-role">Financial Secretary</div>
        </div>
        
        <div class="member-card">
            <div class="member-name">Truth Biangten</div>
            <div class="member-role">Treasurer</div>
        </div>
    </div>
    
    <div class="board-section">
        <h2 class="section-title">Editorial Advisory Board</h2>
        
        <div class="advisory-board">
            <div class="member-card">
                <div class="member-name">Prof. Onje Gye-Wado</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Nnamdi J. Aduba</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Dakas C. J. Dakas</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Yakubu Baba Hassan</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Peter Akper, SAN</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Augustine Agom</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Sylvester S. Shikyil, SAN</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Francis Kwede</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Anthony Ijohor, SAN</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Alphonsus Okoh Alubo, SAN</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. V. Vitalis Tarhaule</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Prof. Timothy Fwa Yerima</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Dr. David U. Ikoni</div>
            </div>
            
            <div class="member-card">
                <div class="member-name">Dr. Mark Yilkaghan Danung</div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>