<?php include("includes/header.php") ?>
<main>
   <section class="text m-t-space m-b-space m-theme--blue">
      <div class="o-container o-container__small m-t-space">
         <h1><?= t('Veelgestelde vragen voor ontwikkelaars van erfgoedsoftware') ?></h1>
         <p><br></p>
         <h2><?= t('Waarom zijn machineleesbare datasetbeschrijvingen belangrijk?') ?></h2>
         <p><?= t('Om machines de datasetbeschrijvingen te laten begrijpen is het van belang dat deze niet alleen leesbaar zijn voor de mens, maar ook voor de machine. Standaarden als <a href="https://schema.org/Dataset">schema.org/Dataset</a> helpen om de semantiek van de datasetbeschrijvingen vast te leggen. Als er rijke informatie wordt geboden, verbetert de vindbaarheid.') ?></p>
         <h2><?= t('Welke informatie bevat een datasetbeschrijving?') ?></h2>
         <p><?= t('De informatie die verplicht en aanbevolen is - op basis van <a href="https://schema.org/Dataset">schema.org/Dataset</a> - staat beschreven in een <a href="https://docs.nde.nl/requirements-datasets/">requirementsdocument</a>.') ?></p>
         <p><?= t('Onderstaande afbeelding geeft de gelaagdheid aan van datasetbeschrijvingen:') ?></p>
         <p><img src="assets/datacatalog-dataset-distribution.svg" style="max-width:100%;margin:0 32px;"></p>
         <h2><?= t('Op welke wijze dienen datasetbeschrijvingen gepubliceerd te worden?') ?></h2>
         <p><?= t('Inhoudelijk dient de datasetbeschrijving te voldoen aan een standaard als <a href="https://schema.org/Dataset">schema.org/Dataset</a> (en later DCAT). Qua weergave, ook wel serialisatie genoemd, zijn er verschillende mogelijkheden:') ?></p>
         <ul>
         <li><?= t('opgenomen in een HTML-pagina als <a href="https://schema.org/docs/gs.html">microdata</a> of <a href="https://www.w3.org/TR/xhtml-rdfa-primer/">RDFa</a>;') ?></li>
         <li><?= t('als &lt;script type="application/ld+json"&gt; blok met <a href="https://json-ld.org/">JSON-LD</a> in een HTML-pagina (aan de serverkant ingevoegd of via JavaScript aan de clientzijde geïnjecteerd);') ?></li>
         <li><?= t('als losse RDF-resource.') ?></li>
         </ul>
         <p><?= t('De meeste (geautomatiseerde) gebruikers verwachten de datasetbeschrijving "ingebed" in de HTML-pagina. Spiders van zoekmachines zoals Google volgen gelinkte JSON-LD-bestanden <b>niet</b>. Ook via JavaScript geïnjecteerde JSON-LD wordt door de meeste spiders niet opgemerkt. Er zijn meer serialisaties van RDF, zoals RDF/XML en Turtle. Spiders van zoekmachines als Google ondersteunen alleen microdata, RDFa en JSON-LD (deze laatste vorm wordt door Google geadviseerd). Omdat vindbaarheid een belangrijk aspect is, wordt het gebruik van inline JSON-LD geadviseerd. Echter, dit laat onverlet dat datasetbeschrijvingen <b>ook</b> in andere serialisatieformaten of via een aparte resource (op basis van content negotiation) worden gepubliceerd.') ?></p>
         <p><?= t('Het Datasetregister ondersteunt ook datacatalogi. Een datacatalogus geeft in één keer informatie over alle beschikbare datasets van een organisatie.') ?></p>
         <h2><?= t('Welke functies biedt het Datasetregister?') ?></h2>
         <p><?= t('Het Datasetregister biedt, naast de website, een tweetal toegangen: een REST API en een SPARQL-endpoint.') ?></p>
         <h2><?= t('Hoe kan een dataset aangemeld worden bij het Datasetregister?') ?></h2>
         <p><?= t('Via de REST API kan een URL worden aangemeld van een pagina waar een datasetbeschrijving wordt gepubliceerd, een directe URL van een RDF-bestand met een datasetbeschrijving of een URL van een datacatalogus.') ?></p>
         <p><?= t('Via deze website kun je via de browser een URL van een datasetbeschrijving of datacatalogus aanmelden, hierbij wordt er gebruik gemaakt van de REST API.') ?></p>
         <h2 id="allowed_domain_names"><?= t('Kan iedereen een datasetbeschrijving toevoegen aan het Datasetregister?') ?></h2>
         <p><?= t('Het aanmelden van datasets via de REST API werkt op basis van een <a href="https://qlever.netwerkdigitaalerfgoed.nl/datasetregister/CYjX1Y?exec=true" target="_blank">lijst van toegestane domeinen</a>. Datasetbeschrijvingen (en datacatalogi) die afkomstig zijn van domeinen op deze lijst worden toegevoegd.') ?></p>
         <p><?= t('Ontbreekt er een domeinnaam van een erfgoedinstelling of leverancier, neem dan contact op.') ?></p>
         <h2><?= t('Hoe kan een datasetbeschrijving gecontroleerd worden?') ?></h2>
         <p><?= t('Via de REST API kan een datasetbeschrijving worden gecontroleerd op de <a href="https://docs.nde.nl/requirements-datasets/">Requirements for Datasets</a>.') ?></p>
         <p><?= t('Je kunt de datasetbeschrijving ook controleren met behulp van de algemenere <a href="https://validator.schema.org/">Schema Markup Validator</a>. Geef hier de URL op van de (online) pagina waarin de datasetbeschrijving is opgenomen of plak een codefragment om de test uit te voeren.') ?></p>
         <h2><?= t('Hoe werkt het Datasetregister, technisch?') ?></h2>
         <p><?= t('Het Datasetregister beoogt een verwijzer naar datasets te worden. Hiertoe crawlt het Datasetregister de URL\'s van aangemelde pagina\'s met datasetbeschrijvingen.') ?></p>
         <p><?= t('De datasetbeschrijvingen worden gecontroleerd en na conversie opgeslagen in een triplestore.') ?></p>
         <p><?= t('Onderstaand ontwerp toont de <i>high-level</i> componenten:') ?></p>
         <p><img src="assets/design.png" style="max-width:100%;margin:0 32px;"></p>
         <h2><?= t('Hoe kan ik het Datasetregister uitproberen?') ?></h2>
         <p><?= t('Via deze website kun je datasetbeschrijvingen aanmelden en doorzoeken.') ?></p>
         <h2><?= t('Hoe kan ik de API van het Datasetregister aanspreken?') ?></h2>
         <p><?= t('De URL van de Datasetregister API is https://datasetregister.netwerkdigitaalerfgoed.nl/api/') ?></p>
         <p><?= t('In de <a href="https://github.com/netwerk-digitaal-erfgoed/registry-poc/blob/master/api-4.md">beschrijving van de API</a> vind je informatie over het endpoint.') ?></p>
         <h2><?= t('Hoe kan ik vanuit mijn collectie-informatiesysteem gebruikmaken van het Datasetregister?') ?></h2>
         <p><?= t('Het gebruik van de API staat open voor alle erfgoedinstellingen en hun leveranciers.') ?></p>
         <h2><?= t('Wie maakt en beheert het Datasetregister?') ?></h2>
         <p><?= t('Het Datasetregister is gemaakt door de samenwerkende erfgoedinstellingen in het <a href="https://www.netwerkdigitaalerfgoed.nl/">Netwerk Digitaal Erfgoed</a> en wordt beheerd en onderhouden door het <a href="https://www.nationaalarchief.nl/">Nationaal Archief</a>. Het Nationaal Archief staat in voor de werking en beschikbaarheid van het Datasetregister.') ?></p>
         <h2><?= t('Wat is de status van het Datasetregister?') ?></h2>
         <p><?= t('Het Datasetregister is klaar om verder gevuld te worden. De requirements, API en deze website zijn stabiel en worden op basis van feedback van gebruikers en leveranciers verfijnd.') ?></p>
         <h2><?= t('Kan ik het Datasetregister nu al gebruiken?') ?></h2>
         <p><?= t('Jazeker! Het Datasetregister wordt nog doorontwikkeld en nog verder gevuld, maar is nu al te gebruiken. We horen dan ook graag wat je ervan vindt. Bijvoorbeeld: zijn de zoekmogelijkheden toereikend? Is de API bruikbaar?') ?></p>
         <p><?= t('Als je een stap verder wilt gaan, dan kun je het Datasetregister in je collectie-informatiesysteem implementeren, zodat collectiebeheerders ermee aan de slag kunnen. Wij ondersteunen je hier graag bij.') ?></p>
         <h2><?= t('Ga je aan de slag?') ?></h2>
         <p><?= t('Ga je aan de slag met het publiceren van datasetbeschrijvingen en de API van het Datasetregister? Laat het ons weten, zodat we je op de hoogte kunnen houden van ontwikkelingen, updates en beschikbaarheid.') ?></p>
         <h2><?= t('Meer weten?') ?></h2>
         <p><?= t('Heb je vragen en/of opmerkingen over de werking van het Datasetregister, neem dan contact op met <a href="mailto:tech@netwerkdigitaalerfgoed.nl?subject=Datasetregister">tech@netwerkdigitaalerfgoed.nl</a>.') ?></p>

      </div>
   </section>
</main>
<?php include("includes/footer.php") ?>
