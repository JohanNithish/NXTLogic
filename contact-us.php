<?
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
$Date=date('Y-m-d h:m:s',time());
if(isset($_POST['submit']))
{    
    

        $messages= '<table width="683" border="0" align="left" style="font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px">
 <tbody>
   <tr>
     <td width="677"><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="font-size:22px; font-weight:bold; color:#9db73c;"><strong>Nxtproject</strong></td>
           </tr>
            <tr>
             <td height="40">&nbsp;</td>
             <td colspan="2" align="left" style="color:#000;font-size:16px;font-weight:bold"><strong> Website Enquiry Details From '.$name.' </strong></td>
           </tr>

         
          <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Name</strong></td>
             <td width="70%">'.$name.'</td>
           </tr>
         
           
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Email id </strong></td>
             <td width="70%">'.$email.'</td>
           </tr>
           
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Mobile Number </strong></td>
             <td width="70%">'.$mobile.'</td>
           </tr>
         
           
<tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>College Name </strong></td>
             <td width="70%">'.$college.'</td>
           </tr>
           <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Department </strong></td>
             <td width="70%">'.$department.'</td>
           </tr>
            <tr>
             <td width="5%" height="25">&nbsp;</td>
             <td width="25%" style=" font-size:12px; font-weight:bold;"><strong>Message </strong></td>
             <td width="70%">'.$comment.'</td>
           </tr>
              
           
         </tbody>
       </table></td>
   </tr>
   <tr>
     <td><table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
         <tbody>
           <tr>
             <td height="40">&nbsp;</td>
             <td>Warm Regards, </td>
             <td>&nbsp;</td>
           </tr>
           <tr>
             <td height="40">&nbsp;&nbsp;</td>
 <td><a href="https://nxtproject.com" target="_blank" style="color: #3e3e3e;"><strong> Nxtproject</strong></a></td>
             <td>&nbsp;</td>
           </tr>
         </tbody>
       </table></td>
   </tr>
 </tbody>
</table>';
        $subject="Enquiry Details From ".$name;
        $to="nxtlogic@gmail.com";
    
        // Additional headers https://www.nxtproject.com/
        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
        $headers .= 'Sender: <noreply@nxtproject.com>' . "\r\n";
        $headers .= 'From: '.$name.' <noreply@nxtproject.com>' . "\r\n";
        $headers .= 'Reply-To: '.$name.' <'.$email.'>' . "\r\n";
            
        $res1=mail($to , $subject, $messages, $headers, '-fnoreply@nxtproject.com');
       if($res1)
{
  $msg="Thank you for contacting us. We will get back you shortly !!!";
  header('location:contact-us.php?msg='.$msg);
  
   
}
else
{
    $errors = "Error Occured. Try Once Again";
 
  // echo "<script>window.top.location.href ='career.php'; window.close();</script>";
}
}

//echo $messages;
?>
<!doctype html>
<html class="no-js" lang="en">

    <head>

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="Nxtlogic Software Solutions" />

    <title>PhD Consultancy, Academic Projects Ideas | Internship Services in Coimbatore</title>
    <meta name="description" content="Nxtlogic is the Best Final Year Project Center to achieve outstanding results with expert guidance, innovative ideas, and hands-on support. We specialize in delivering high-quality, industry-relevant projects that guarantee academic excellence and career success"/>
    <meta name="keywords" content="PhD Consultants, PhD Survey Assistance, PhD Proposal Writing, PhD Article Writing, PhD Journal Publication, PhD Synopsis Writing Help, PhD Thesis Writing, PhD Plagiarism Check, PhD Formatting Guidelines, PhD in Computer Science, PhD in Management, PhD in Mathematics, PhD in English Literature, eee confrance paper writing services"  />


 
    <meta name="robots" content="index, follow">
    <meta name="format-detection" content="telephone=no">
    <meta name="google-site-verification" content="nbKnD4QAatsmKOlOnf0TmR_P5_wE_G3y-UDsOirHaGo" />
    <meta name="search engines" content="ALL">  
    
    <link rel="publisher" href="<https://www.facebook.com/Nxtlogic>" />
    <link rel="publisher" href="<https://x.com/nxtlogic_tweet>" />
    <link rel="publisher" href="<https://www.instagram.com/nxtlogic/>" />
    <link rel="publisher" href="<https://www.linkedin.com/company/nxtlogic-software-solutions>" />
    <link href="https://www.nxtproject.com/contact-us" rel="canonical" />
    <link rel="alternate" hreflang="en-IN" href="https://www.nxtproject.com/contact-us" />
    <link href="assets/images/favicon.ico" rel="icon" type="image/ico" />

    <!-- Open Graph Tags -->
    <meta property="og:title" content="PhD Proposal Writing Services in Coimbatore | India | Survey and Journal Writing | Plagiarism Checking | Paper Publication | Research and Development | PhD Project Research Center in India | 
Coimbatore | Nxtlogic | PhD Project Assistance in Coimbatore | India | PhD Project Guidance in Coimbatore | Tamilnadu | Dissertation Writing Service | Journal Paper Writing Services | 
Manuscript Writing Services in India | Article Writing Assistance | Journal writing services in Coimbatore | Thesis writing Service in India | Top Thesis Writing Services | 
Best Thesis Writing Service in Tamilnadu | Free Online Thesis Writer | Phd Dissertation Writing Services | Master Thesis Writing Service | Thesis Word Format | Survey Paper Writing | 
Survey Paper Sample | Survey Paper Format PDF | Survey Paper Format IEEE  | Plagiarism Checker for Thesis | plagiarism Correction Service | Grammar Correction | Research and Development for Phd and Mphil | 
Synopsis Writing Services | Problem Identification | Research Proposal Writing Services | Business Proposal Writing Services | Government Proposal Writing Services | Research Papers for PhD | 
Base Paper for PhD Projects |  Base Paper for MPhil Projects | Paper Publication Support | Research Paper Publication Help | Journal Publication Services | International Journals | UGC Journals | 
SCOPUS Journals | SCI Journals | SCIE Journals | ANNEXURE Journals | ELSEVIER Journals | SPRINGER Journals | INDERSCIENCE Journals | Thesis writing support for Anna University | 
Journal Writing Service for Bharathiar University | Thesis Writing Experts | Data Mining Research Topics in Computer Science | Phd research Topics in Big Data Analytics | 
Research Topics in Cloud Computing Security | Latest Research Topics in Computer Networks for Phd | Current Research Topics in Digital Image Processing | Machine Learning | 
Deep Learning | Bioinformatics | Finance | Human Resources | Marketing | Microbiology | Management | research-and-development | Nxtlogic | Nxtproject" >
    <meta property="og:description" content="We offer PhD Thesis Writing Assistance Support | Leading Internship Training | Best Final Year Project Center Near Me | Contact us : Mail:nxtlogic@gmail.com ; Mobile: +91-98946 94339. | Nxtlogic | Nxtproject">
    <meta property="og:url" content="https://www.nxtproject.com/contact-us">
    <meta property="og:image" content="assets/images/Nxtlogic-Software-Solutions.png">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Nxtlogic Software Solutions">

    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="PhD Proposal Writing Services in Coimbatore | India | Survey and Journal Writing | Plagiarism Checking | Paper Publication | Research and Development | PhD Project Research Center in India | 
Coimbatore | Nxtlogic | PhD Project Assistance in Coimbatore | India | PhD Project Guidance in Coimbatore | Tamilnadu | Dissertation Writing Service | Journal Paper Writing Services | 
Manuscript Writing Services in India | Article Writing Assistance | Journal writing services in Coimbatore | Thesis writing Service in India | Top Thesis Writing Services | 
Best Thesis Writing Service in Tamilnadu | Free Online Thesis Writer | Phd Dissertation Writing Services | Master Thesis Writing Service | Thesis Word Format | Survey Paper Writing | 
Survey Paper Sample | Survey Paper Format PDF | Survey Paper Format IEEE  | Plagiarism Checker for Thesis | plagiarism Correction Service | Grammar Correction | Research and Development for Phd and Mphil | 
Synopsis Writing Services | Problem Identification | Research Proposal Writing Services | Business Proposal Writing Services | Government Proposal Writing Services | Research Papers for PhD | 
Base Paper for PhD Projects |  Base Paper for MPhil Projects | Paper Publication Support | Research Paper Publication Help | Journal Publication Services | International Journals | UGC Journals | 
SCOPUS Journals | SCI Journals | SCIE Journals | ANNEXURE Journals | ELSEVIER Journals | SPRINGER Journals | INDERSCIENCE Journals | Thesis writing support for Anna University | 
Journal Writing Service for Bharathiar University | Thesis Writing Experts | Data Mining Research Topics in Computer Science | Phd research Topics in Big Data Analytics | 
Research Topics in Cloud Computing Security | Latest Research Topics in Computer Networks for Phd | Current Research Topics in Digital Image Processing | Machine Learning | 
Deep Learning | Bioinformatics | Finance | Human Resources | Marketing | Microbiology | Management | research-and-development | Nxtlogic | Nxtproject ">
    <meta name="twitter:description" content="We offer PhD Thesis Writing Assistance Support | Leading Internship Training | Best Final Year Project Center Near Me | Contact us : Mail:nxtlogic@gmail.com ; Mobile: +91-98946 94339. | Nxtlogic | Nxtproject">
    <meta name="twitter:image" content="assets/images/Nxtlogic-Software-Solutions.png">
    <meta name="twitter:site" content="@your_twitter_handle">
    <meta name="twitter:creator" content="@abc">
    
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/odometer.css">
    <link rel="stylesheet" href="assets/css/jarallax.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/aos.css">
    <link rel="stylesheet" href="assets/css/default.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    

<script type='application/ld+json'>

{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Nxtlogic Software Solutions",
  "url": "https://www.nxtproject.com/contact-us",
  "logo": "https://www.nxtproject.com/nxtlogic-sofware-solutions.png",
  "description": "Nxtproject offers website development, PhD. assistance, academic writing, journal publication, internship training services.",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "No.415/1, Vivekananda Rd, Opp. of Zudio, Ram Nagar, Gandhipuram",
    "addressLocality": "Coimbatore",
    "addressRegion": "Tamil Nadu",
    "postalCode": "641009",
    "addressCountry": "IN"
  },
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "telephone": "+91-9894694339",
      "contactType": "customer service",
      "areaServed": "IN",
      "availableLanguage": "English"
    }
  ],
  "sameAs": [
    "https://www.nxtlogic.com",
    "https://www.facebook.com/Nxtlogic",
    "https://x.com/nxtlogic_tweet",
    "https://www.instagram.com/nxtlogic/",
    "https://www.linkedin.com/company/nxtlogic-software-solutions"
  ],
  "founder": {
    "@type": "Person",
    "name": "Gokul"
  },
  "areaServed": "India",
  "location": {
    "@type": "Place",
    "name": "Nxtlogic Software Solutions",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "No. 415/1, Vivekananda Rd, Opp. of Zudio, Peranaidu Layout, Ram Nagar, Gandhipuram",
      "addressLocality": "Coimbatore",
      "addressRegion": "Tamil Nadu",
      "postalCode": "641009",
      "addressCountry": "IN"
    }
  },
  "openingHours": "Mo-Sa 09:00-18:00",
  "paymentAccepted": ["Cash", "Credit Card", "UPI"],
  "priceRange": "$$$",
  "actionableFeedbackPolicy": {
    "@type": "CreativeWork",
    "name": "Terms and Conditions",
    "url": "https://www.nxtproject.com/terms-and-conditions"
  },
  "keywords": [
    "PhD Thesis Writing Services",
    "Ph.D. Assistance",
    "Journal Publication",
    "IEEE Conference Paper Writing",
    "Masters Dissertation Writing Services",
    "Internship Training",
    "Free Internship Programs",
    "Final Year Project Center"
  ],
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://www.nxtproject.com/?s={search_term_string}",
    "query-input": "required name=search_term_string"
  },
  "hasMap": "https://www.google.com/maps/place/11.016910812363024,76.96122648650692"
}
    </script>
    

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-6EFKHM60TE"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'G-6EFKHM60TE');
    </script>


</head>
<body>


    <button class="scroll-top scroll-to-target" data-target="html">
        <i class="fas fa-angle-up"></i>
    </button>
 <? include "header.php"; ?>

    <!-- main-area -->
    <main class="fix"> 
            <section class="breadcrumb-area breadcrumb-bg" data-background="assets/images/contactusbanner.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="breadcrumb-content">
                                <h1 class="title bantxt">Contact Us – Nxtlogic PhD Consultancy, Academic Projects & Internship Services</h1> 
                                <h6>Have Questions or need Assistance? Get in touch with Nxtlogic!</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="breadcrumb-shape-wrap">
                    <img src="assets/img/images/breadcrumb_shape01.png" alt="">
                    <img src="assets/img/images/breadcrumb_shape02.png" alt="">
                </div>
            </section>
            <section class="inner-contact pt-0 pt-lg-4">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-12">
                            <div class="inner-contact-area">  
                                <h2 class="cent">Choose the Best Final Year Project Center for Outstanding Results</h2>
                                <strong class="cent">Ph.D., Internship, or Final Year Project Inquiry</strong>
                            </div>
                        </div>
                    </div>


                  




                    <div class="row align-items-center">
                       
                         <div class="col-lg-12">
                             <div class="row"> 
                               <div class="col-lg-3 col-md-6 mb-3">
                            <div class="contact-item">
                                <div class="features-content">
                                    <div class="content-top">
                                        <div class="icon">
                                            <img src="assets/images/location.svg" alt="">
                                        </div>
                                        <h2 class="title">Coimbatore</h2>
                                        <br>
                                    </div>
                                    <p> No.415/1, Vivekananda Rd, Opp. of Zudio, Ram Nagar, Gandhipuram, Coimbatore, Tamil Nadu 641009 </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="contact-item">
                                <div class="features-content">
                                    <div class="content-top">
                                        <div class="icon">
                                            <img src="assets/images/location.svg" alt="">
                                        </div>
                                        <h2 class="title">Chennai</h2>
                                          <br>
                                    </div>
                                    <p>No.60, Pandian Street, Mogappair East, Chennai - 600 037, Tamil Nadu , India.</p>
                                </div>
                            </div>
                        </div>

                         
                                     <div class="col-lg-3 col-md-6 mb-3">
                            <div class="contact-item">
                                <div class="features-content">
                                    <div class="content-top">
                                        <div class="icon">
                                            <img src="assets/images/location.svg" alt="">
                                        </div>
                                        <h2 class="title">Bangalore</h2>
                                          <br>
                                    </div>
                                    <p>No. 11, Phase II, Koramangala, 8th Block, Bangalore - 560 034, Karnataka, India.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-3">
                            <div class="contact-item">
                                <div class="features-content">
                                    <div class="content-top">
                                        <div class="icon">
                                            <img src="assets/images/location.svg" alt="">
                                        </div>
                                        <h2 class="title">Thiruvananthapuram</h2>
                                          <br>
                                    </div>
                                    <p>Dharmalayam Rd,
                                        Santhi Nagar, Pulimoodu,
                                        Thiruvananthapuram - 695001,
                                        Kerala, India.</p>
                                </div>
                            </div>
                        </div>
                                 </div>
</div>

  <div class="col-lg-12">
                             <div class="row justify-content-center"> 
                               <div class="col-lg-4">
                            <div class="features-item">
                                <div class="features-content">
                                    <div class="content-top">
                                        <div class="icon">
                                            <img src="assets/images/iphone.png" alt="">
                                        </div>
                                        
                                        
                                           
                                        <div class="content">
                                                    <a href="tel:+91 98 946 94 339">+91 - 98 946 94 339</a>
                                                </div>
                                                
                                                  <div class="content">
                                                    <a href="tel:+91  99 52 52 84 51">+91 - 99 52 52 84 51</a>
                                                </div>
                                                
                                    </div>
                                    <p>  </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="features-item">
                                <div class="features-content">
                                    <div class="content-top">
                                        <div class="icon">
                                            <img src="assets/images/email.png" alt="">
                                        </div>
                                       
                                   
                                   <div class="content">
                                                   <a href="mailto:nxtlogic@gmail.com">nxtlogic@gmail.com </a>
                                                    <p></p>
                                                </div>
                                                <div class="content">
                                                   <a href="mailto:info@nxtlogic.com">info@nxtlogic.com</a>
                                                    <p></p>
                                                </div>
                                                 </div>
                                </div>
                            </div>
                        </div>

                         
                                 
                    
                                 </div>
</div>
                        
                      
                    </div>
                </div>
            </section> 

         <!--   <section class="contact-area-address">
                <div class="container">
                    <div class="row justify-content-center">
                    
                    </div>
                </div>
            </section>-->
         <? include "enquiry-form.php";?>

            <div class="contact-map">
                <iframe style="width: 100%; height: 500px; border: 0px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.292689200773!2d76.9612394!3d11.016652700000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x912496a4200aea5c!2sNxtlogic%20-%20Best%20Project%20Center%20In%20Coimbatore%20%26%20Chennai!5e0!3m2!1sen!2sin!4v1651767237422!5m2!1sen!2sin" width="600" height="450" frameborder="0"  allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
            </div>
            
        </main>
        <?  if($msg!='' || $errors!=''){?>
<div class="swal2-container swal2-center swal2-backdrop-show"><div aria-labelledby="swal2-title" aria-describedby="swal2-content" class="swal2-popup swal2-modal swal2-icon-error swal2-show" tabindex="-1" role="dialog" aria-live="assertive" aria-modal="true" style="display: flex;"><div class="swal2-header">
  <? if($msg!=''){?>
   
    <div class="swal2-icon swal2-success swal2-icon-show" style="display: flex;">
  <div class="swal2-success-circular-line-left"></div>
  <span class="swal2-success-line-tip"></span>
  <span class="swal2-success-line-long"></span>
  <div class="swal2-success-ring"></div>
  <div class="swal2-success-fix"></div>
  <div class="swal2-success-circular-line-right"></div>
</div>
    <h2 class="swal2-title" id="swal2-title" style="display: flex;">Success</h2><div class="swal2-content"><div id="swal2-content" class="swal2-html-container" style="display: block;"><?=$msg;?></div></div>
    <div class="swal2-actions"><a href="contact-us.php" class="swal2-confirm swal2-styled" aria-label="" style="display: inline-block; border-left-color: rgb(48, 133, 214); border-right-color: rgb(48, 133, 214);">OK</a>
<?}if($errors!=''){?>
<div class="swal2-icon swal2-error swal2-icon-show" style="display: flex;"><span class="swal2-x-mark">
        <span class="swal2-x-mark-line-left"></span>
        <span class="swal2-x-mark-line-right"></span>
      </span>
    </div>
  <h2 class="swal2-title" id="swal2-title" style="display: flex;">Oops...</h2><div class="swal2-content"><div id="swal2-content" class="swal2-html-container" style="display: block;"><?=$errors;?></div></div>
    <div class="swal2-actions"><a href="contact-us.php" class="swal2-confirm swal2-styled" aria-label="" style="display: inline-block; border-left-color: rgb(48, 133, 214); border-right-color: rgb(48, 133, 214);">OK</a>
<?}?>
    </div></div></div></div>
<?}?>
<? include "footer.php"; ?>
    <!-- JS here -->
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <script src="assets/js/jquery.odometer.min.js"></script>
    <script src="assets/js/jquery.appear.js"></script>
    <script src="assets/js/gsap.js"></script>
    <script src="assets/js/ScrollTrigger.js"></script>
    <script src="assets/js/SplitText.js"></script>
    <script src="assets/js/gsap-animation.js"></script>
    <script src="assets/js/jarallax.min.js"></script>
    <script src="assets/js/jquery.parallaxScroll.min.js"></script>
    <script src="assets/js/particles.min.js"></script>
    <script src="assets/js/jquery.easypiechart.min.js"></script>
    <script src="assets/js/jquery.inview.min.js"></script>
    <script src="assets/js/swiper-bundle.min.js"></script>
    <script src="assets/js/slick.min.js"></script>
    <script src="assets/js/ajax-form.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
    <script src="assets/js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>
