import menu from './menu-icon.json';

// Shape-only Lottie compositions for the calendar and registration ticket.
function line(points) {
    const zero = points.map(() => [0,0]);
    return {ty:'sh',ks:{a:0,k:{i:zero,o:zero,v:points,c:false}}};
}
function drawing(paths) {
    return {v:'5.7.0',fr:30,ip:0,op:18,w:32,h:32,layers:[{
        ty:4,ind:1,ip:0,op:18,st:0,sr:1,ks:{o:{a:0,k:100},r:{a:0,k:0},p:{a:0,k:[0,0]},a:{a:0,k:[0,0]},s:{a:0,k:[100,100]}},
        shapes:[...paths.map(line),{ty:'st',c:{a:0,k:[0.60,0.11,0.11,1]},o:{a:0,k:100},w:{a:0,k:2},lc:2,lj:2},
        {ty:'tm',s:{a:0,k:0},e:{a:1,k:[{t:0,s:[6],e:[100],i:{x:[0.6],y:[1]},o:{x:[0.3],y:[0]}},{t:16,s:[100]}]},o:{a:0,k:0},m:1}]
    }]};
}
export const animations = {
    menu,
    calendar:drawing([[[5,8],[27,8],[27,27],[5,27],[5,8]],[[5,14],[27,14]],[[11,5],[11,10]],[[21,5],[21,10]],[[11,20],[15,23],[21,17]]]),
    ticket:drawing([[[5,7],[27,7],[27,25],[5,25],[5,7]],[[10,13],[21,13]],[[10,19],[17,19]]])
};
