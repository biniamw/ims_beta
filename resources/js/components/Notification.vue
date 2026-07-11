<template>
<li class="nav-item dropdown dropdown-notification mr-25" > <a class="nav-link" href="javascript:void(0);" data-toggle="dropdown"><i class="ficon" data-feather="bell"></i><span class="badge badge-pill badge-danger badge-up">{{totalUnreadNotification}}</span></a>
  <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
     <li  class="dropdown-menu-header">
      <div class="dropdown-header d-flex">
          <h4 class="notification-title mb-0 mr-auto">Notifications</h4>
          <div class="badge badge-pill badge-light-primary">{{totalUnreadNotification}} New</div>
      </div>
          <li v-if="unreadNotification.length==0"> <a href="javascript:;">No new notification is available</a><li>
           <li class="scrollable-container media-list"  > 
              <notification-item v-for="punread in unreadNotification" v-bind:key="punread.id" :unread="punread" ></notification-item>  
         
            
         <div class="media d-flex align-items-center">
             <h6 class="font-weight-bolder mr-auto mb-0">Seen Notifications</h6>
             <div class="custom-control custom-control-primary custom-switch">
             <div class="badge badge-pill badge-light-primary">{{readNotification.length}} Seen</div>
          </div>
         </div>
          <div v-for="read in readNotification" v-bind:key="read.id">
         <a class="d-flex" :href="read.data.url" >
         <div class="media d-flex align-items-start">
          <div class="media-left">
              <div class="avatar bg-light-danger">
                    <div class="avatar"><img src="app-assets/images/portrait/small/default-profile-pic.jpg" alt="avatar" width="50" height="50"></div>
              </div>
          </div>
          <div class="media-body">
              <p class="media-heading"><span class="font-weight-bolder">{{read.data.username}}</span>&nbsp;🕓 seen  {{read.read_at | formattedDate}}</p><small class="notification-text" style="font-size:15px; color:gray;">{{read.data.message}}</small>
          </div>
      </div>
       </a>
          </div>
       </li>
       
           <li class="dropdown-menu-footer" @click="markNotificationAsRead"><a class="btn btn-primary btn-block" href="javascript:void(0)"  v-if="unreadNotification.length > 0">Read all notifications</a></li>

  </ul>
      
          
          </li>

         
</template>
<script>
   import NotificationItem from './NotificationItem.vue';
    export default {
        props: ['unreads', 'reads', 'userid'],
       components: {NotificationItem},
       data() {
          return {
            unreadNotification: this.unreads,
            readNotification: this.reads,
            totalUnreadNotification: this.unreads.length,
            
           }
           
         },
         filters: {
           formattedDate(value) {
            return moment(value).fromNow()
           }
           },
         methods: {
          markNotificationAsRead() {
            if (this.totalUnreadNotification) {
              
              axios.get('/allMarkAsread');
              this.totalUnreadNotification = 0;
               window.location.href='/ims';
                 }
                },
                
             showUserProfile(notify) {
                     // If it's okay let's create a notification
                   var notification = new Notification(notify.username + "\n"+notify.message+"  ");
                   notification.onclick = function (event) {
                   event.preventDefault(); // prevent the browser from focusing the Notification's tab
                   window.open(notify.url, '_blank');
                  }

               },
              
         },
        mounted() { 
           
            console.log('Component mounted.');
            console.log('user id='+this.userid);
            //console.log('read date='+this.readNotification[3]);
            console.log('permis='+Notification.permission);

              Echo.private('App.Models.User.'+this.userid)
              .notification((notification) => {
              console.log(notification);
               let newUnreadNotifications = {data: {username: notification.username, message: notification.message,url: notification.url},id: notification.id};
                this.unreadNotification.push(newUnreadNotifications);
                this.totalUnreadNotification++;
                
              //alert('ss');
              if (!("Notification" in window)) {
               alert("This browser does not support desktop notification");
              }

              else if (Notification.permission === "granted") {
                 this.showUserProfile(notification);
             }

             else if (Notification.permission !== "denied") {
               Notification.requestPermission(function (permission) {
              // If the user accepts, let's create a notification
              if (permission === "granted") {
                this.showUserProfile(notify);
              }

             });
           }
            });

        
        }

        
    }
</script>
