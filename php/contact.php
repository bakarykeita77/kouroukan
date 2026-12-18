<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>contact</title>
        
        <link rel="stylesheet" href="../css/contact.css"/>
    </head>
    <body>
                
        <div class="page_head"><?php require __DIR__ . '/../includes/tete-de-page.php'; ?></div>
        <?php require __DIR__ . '/../includes/haut-de-page.php'; ?>
        <div class="cover">
            <div class="page_body" id="body_contact">
                
                <div id="menu_title">
                    <i class="fa-solid fa-address-card"></i>
                    <h1>ߊ߲ ߠߊߛߐ߬ߘߐ߲߬</h1>
                </div>
                <div id="menu_contact">
                    
                    <div class="contact_card" id="contact_email"> 
                        <div class="contact_icone" id="">&#9993;</div>
                        <div class="contact_description" id="">
                            ߣߌ߫ ߡߍ߲ ߦߴߊ߬ ߝߍ߬ ߞߊ߬ ߡߊ߬ߞߕߌ߬ߟߌ ߞߍ߫ ߥߟߊ ߞߊ߬ ߡߙߌߦߊ ߛߎ−ߎ−ߛߎ߫ ߦߌ߬ߘߊ߬߸ ߏ߬ ߘߴߏ߬ ߞߍ߫. ߊ߲ ߖߟߌ߫ ߦߴߊߟߎ߫ ߟߊ߫ ߞߎߡߊ߫ ߛߊߣߌߡߊ߲ ߠߎ߬ ߟ߫. ߊ߲ ߘߌ߫ ߞߐߝߟߌ ߘߴߊߟߎ߫ ߡߊ߬ ߕߎ߬ߡߊ߬ ߜߘߍ߫.
                        </div>
                        <p class="contact_btn" id="">ߛߓߍ ߗߋ߫ ߊ߲ ߡߊ߬</p>
                    </div>
                    <hr/>
                    <div class="contact_card" id="contact_phone">
                        <div class="contact_icone" >&#9990;</div>
                        <div class="contact_description" id=""></div>
                        <p class="contact_btn" id="">ߊ߲ ߥߟߋ߫</p>
                    </div>
                    <hr/>
                    <div class="contact_card" id="contact_agence">
                        <div class="contact_icone" id="">&#127757;</div>
                        <div class="contact_description" id="">
                            ߣߌ߫ ߡߐ߭ ߡߍ߲ ߠߎ߬ ߦߋ߫ ߛߙߍߜߘߍ߬߸ ߊ߲ ߡߊߞߍߣߍ߲߫ ߜ߭ߏ߬ߣߌߦߊ߬ ߞߎ߲߬ߘߊ ߟߊ߫. ߔߊ߬ߔߘߊ ߝߟߍ߫߹
                        </div>
                        <p class="contact_btn" id="">ߛߋ߫ ߊ߲ ߝߍ߬</p>
                    </div>
                    
                </div>
            </div>
            
            <div id="contact_cover">
                
                <div class="contact_formulaire" id="agence_formulaire">
                    <span class="fermeture_de_parent">&times;</span>
                    <h1 class="formulaire_titre"> ߛߓߍߘߊ ߦߙߐ</h1>
                    <div id="contact_position">
                        <div id="contact_plan"></div>
                        <div id="contact_horaire">
                            <h3>ߥߊߟߌ߫ ߕߎߡߊ</h3>
                            <table>
                                <tr>
                                    <td>ߞߐ߬ߓߊ߬ߟߏ߲</td>
                                    <td>߈:߀߀</td>
                                    <td>-</td>
                                    <td>߁߆:߀߀</td>
                                </tr>
                                <tr>
                                    <td>ߞߐ߬ߟߏ߲</td>
                                    <td>߈:߀߀</td>
                                    <td>-</td>
                                    <td>߁߆:߀߀</td>
                                </tr>
                                <tr>
                                    <td>ߞߎ߬ߣߎ߲߬ߟߏ߲</td>
                                    <td>߈:߀߀</td>
                                    <td>-</td>
                                    <td>߁߆:߀߀</td>
                                </tr>
                                <tr>
                                    <td>ߓߌߟߏ߲</td>
                                    <td>߈:߀߀</td>
                                    <td>-</td>
                                    <td>߁߆:߀߀</td>
                                </tr>
                                <tr>
                                    <td>ߛߌ߬ߣߌ߲߬ߟߏ߲</td>
                                    <td>߈:߀߀</td>
                                    <td>-</td>
                                    <td>߁߂:߀߀</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="contact_formulaire" id="phone_formulaire">
                    <span class="fermeture_de_parent">&times;</span>
                    <h1 class="formulaire_titre">ߜߋߟߋ߲߫ ߜߋߟߋ߲</h1>
                </div>
                <div class="contact_formulaire" id="email_formulaire">
                    <span class="fermeture_de_parent">&times;</span>
                    <h1 class="formulaire_titre">ߗߋ߫ ߛߓߍ</h1>
                    <div>
                        <form action="#" id="contact_form">
                            <input type="text" name="contact_nom:" id="contact_nom" placeholder="ߕߐ߮ ߣߌ߫ ߖߊ߬ߡߎ߲">
                            <input type="text" name="contact_email" id="contact_email" placeholder="ߛߊ߲߬ߓߊ߬ߕߐ߮">
                            <textarea name="contact_message" id="contact_message" rows="8"></textarea>
                            <input type="submit" name="contact_submit" id="contact_submit" value="ߊ߬ ߟߥߊ߫">
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
        
        <script src="../js/contact.js"></script>
    </body>
</html>