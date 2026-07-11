<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
  background-color: black;
}

.card-project{
    background-color: white;
    border: 5px solid black;
    overflow: hidden;
    border-radius: 10px;
    transition: 0.7s ease;
    display: grid;
    grid-template-rows: auto 1fr;
}

.card-project:hover{
    transform: scale(1.1);
}

.img-project {
  display: grid;
  place-items: center;
  overflow: hidden;
}
.img-project img{
  display: block;
  vertical-align: bottom;
  aspect-ratio: 1 / .5;
  max-width: 100%;
  object-fit: cover;
}

.card-project:hover .img-project{
    opacity: 0.9;
}

.info-project{
    padding: .5em;
    display: grid;
}

.category{
    font-size: 1em;
    color: black;
    margin-block: 0 1em;
}

.title-project{
    display: flex;
    justify-content: space-between;
    font-weight: 800;
    margin-top: auto;
    text-align: center;
}
.content{
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(20%, 1fr));
    gap: 1em;
}
</style>
</head>
<body>
<section class="projects" id="projects">
  
  <div class="content">
    @foreach ( $afmembers as $member )
    <div class="card-project">
    
    <div class="info-project" style="text-align: center;">
           <strong class="category">
            <span>{{ $member->firstname }}  {{ $member->middlename }} {{ $member->lastname }} </span>
        </strong>
        </div>
        <div class="img-project">
            <img src="{{ asset('/qrcode/'.$member->qrcode) }}">
        </div>
         <div class="info-project" style="text-align: center;">
           <strong class="category">
            <span>Particapant ተሳታፊ Hirmmataa</span>
        </strong>
        </div>
    </div>
    @endforeach
  </div> 
 </section>
</body>
</html>