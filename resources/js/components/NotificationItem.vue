<template>
<li  @click="markAsRead"><a class="d-flex" style="background-color:#e5e4e2;" :href="userUrl">
       <div class="media d-flex align-items-start">
            <div class="media-left">
           <div class="avatar"><img src="app-assets/images/portrait/small/default-profile-pic.jpg" alt="avatar" width="50" height="50"></div>
           </div>
         <div class="media-body">
         <p class="media-heading"><span class="font-weight-bolder"> {{ unread.data.username }} 🕓 </span> {{countup }}</p><small class="notification-text" style="font-size:15px; color:gray;"> {{ unread.data.message }}.</small>
         </div>
         </div>
         </a>
         </li>

      
      
      
</template>

<script>

export default {
   
   props:['unread'],
   data(){
     return{
        userUrl: this.unread.data.url,
        countup: this.unread.created_at,
       
     }
   },
     methods: {
        markAsRead()
        {
          $.get("/markAsread" +'/' + this.unread.id , function (data) 
        {
              window.location.href=this.unread.data.url;
        });    
        }
     },
   mounted(){
    
      this.userUrl = this.unread.data.url;
      this.countup=moment(this.unread.created_at).fromNow();            
   }

   

   
}
</script>
