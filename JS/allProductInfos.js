//[NO, name, imgURL, price, type, category,(庫存?)]
//所有商品的資訊放這 (還沒有加到資料庫 可以寫query把所有資料加到order)
const ClothingInfos = [
[1, "進擊的巨人聯名系列", "https://www.uniqlo.com/tw/hmall/test/u0000000017458/main/first/561/1.jpg",390, "clothing","男生長袖",666], 
[2, "男裝 法蘭絨格紋襯衫(長袖", "https://www.uniqlo.com/tw/hmall/test/u0000000017042/main/first/561/1.jpg", 790,"clothing", "男生長袖",10], 
[3, "男裝 休閒高領上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017855/main/first/561/1.jpg", 590,"clothing", "男生長袖",10], 
[4, "男裝 KAWS休閒印花上衣", "https://www.uniqlo.com/tw/hmall/test/u0000000017541/main/first/561/1.jpg", 590,"clothing", "男生長袖",10], 
[5, "男裝 Mickey Shines印花休閒上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017760/main/first/561/1.jpg", 590,"clothing", "男生長袖",20], 
[6, "男裝 Mickey Shines印花休閒上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017757/main/first/561/1.jpg", 590,"clothing", "男生長袖",10],
[7, "男裝 刷毛休閒中高領T恤(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017857/main/first/561/1.jpg", 390,"clothing", "男生長袖",15],
[8, "男裝 高領休閒長袖上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017855/main/first/561/1.jpg",990,"clothing", "男生長袖",10], 
[9, "男裝 刷毛休閒連帽上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017858/main/first/561/1.jpg", 790,"clothing", "男生長袖",10], 
[10, "男裝 休閒開襟外套(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017264/main/first/561/1.jpg", 590,"clothing", "男生長袖",10], 
[11, "男裝 休閒連帽外套(長袖)(線條)", "https://www.uniqlo.com/tw/hmall/test/u0000000018154/main/first/561/1.jpg", 590,"clothing", "男生長袖",10], 
[12, "男裝 休閒連帽外套(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017265/main/first/561/1.jpg", 690,"clothing", "男生長袖",20],
[13, "男裝 DRY彈性休閒連帽外套(長袖)(拼色)", "https://www.uniqlo.com/tw/hmall/test/u0000000017500/main/first/561/1.jpg", 990,"clothing", "男生長袖",10],
[14, "男裝 DRY彈性休閒連帽外套(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017496/main/first/561/1.jpg", 990,"clothing", "男生長袖",15],
[15, "男裝 休閒連帽外套(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017466/main/first/561/1.jpg", 990,"clothing", "男生長袖",10], 
[16, "男裝 休閒連帽外套 (長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000015026/main/first/561/1.jpg", 990,"clothing", "男生長袖",10], 
[17, "男裝 休閒連帽外套 (長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000014073/main/first/561/1.jpg", 990,"clothing", "男生長袖",10], 
[18, "男裝 休閒連帽外套 (長袖)","https://www.uniqlo.com/tw/hmall/test/u0000000018035/main/first/561/1.jpg" , 990,"clothing", "男生長袖",20],


[19, "男裝 Hybird羽絨大衣", "https://www.uniqlo.com/tw/hmall/test/u0000000017808/main/first/561/1.jpg", 3990,"clothing", "男生大衣",10],
[20, "男裝 再生Hybird羽絨大衣", "https://www.uniqlo.com/tw/hmall/test/u0000000017959/main/first/561/1.jpg", 2490, "clothing","男生大衣",15],
[21, "男裝 Hybrid羽絨連帽外套(3D剪裁)", "https://www.uniqlo.com/tw/hmall/test/u0000000017809/main/first/561/1.jpg", 1990,"clothing", "男生大衣",5],
[22, "男裝 防風無縫羽絨連帽外套(3D剪裁)", "https://www.uniqlo.com/tw/hmall/test/u0000000017807/main/first/561/1.jpg", 2990,"clothing", "男生大衣",15],
[23, "男裝 刷毛連帽拼接外套(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017960/main/first/561/1.jpg", 3490,"clothing", "男生大衣",5],
[24, "男裝 長刷毛外套(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017513/main/first/561/1.jpg", 1490,"clothing", "男生大衣",9],
[25, "男裝 刷毛外套(長袖)(拼色)", "https://www.uniqlo.com/tw/hmall/test/u0000000017506/main/first/561/1.jpg", 1790,"clothing", "男生大衣",18],
[26, "男裝 MA-1飛行外套", "https://www.uniqlo.com/tw/hmall/test/u0000000017470/main/first/561/1.jpg", 1490,"clothing", "男生大衣",15], 

[27, "女裝 休閒圓領上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000018004/main/first/561/1.jpg", 790,"clothing", "女生長袖",15], 
[28, "女裝 休閒連帽上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000014097/main/first/561/1.jpg" ,1290,"clothing", "女生長袖",15],  
[29, "女裝 嫘縈上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000018206/main/first/561/1.jpg",390,"clothing", "女生長袖",15], 
[30, "女裝 嫘縈開領上衣(七分袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000016875/main/first/561/1.jpg", 890,"clothing", "女生長袖",15],  
[31, "女裝 嫘縈條紋開領上衣(七分袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017194/main/first/561/1.jpg", 790,"clothing", "女生長袖",15],  
[32, "女裝 嫘縈上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017194/main/first/561/1.jpg", 790,"clothing", "女生長袖",15],  
[33, "女裝 嫘縈上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017194/main/first/561/1.jpg", 790,"clothing", "女生長袖",15],  
[34, "女裝 嫘縈半開襟細褶上衣(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017194/main/first/561/1.jpg", 790,"clothing", "女生長袖",15],  
[35, "女裝 柔軟磨毛格紋襯衫(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017765/main/first/561/1.jpg", 890,"clothing", "女生長袖",15],
[36, "女裝 柔軟磨毛襯衫(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017765/main/first/561/1.jpg", 790,"clothing", "女生長袖",15],  
[37, "女裝 法蘭絨格紋長版襯衫(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017765/main/first/561/1.jpg",990,"clothing", "女生長袖",15],  
[38, "女裝 牛津長版襯衫(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000018051/main/first/561/1.jpg", 1290,"clothing", "女生長袖",15],  
[39, "女裝 垂墜風條紋襯衫(長袖) ", "https://www.uniqlo.com/tw/hmall/test/u0000000018051/main/first/561/1.jpg" ,990,"clothing", "女生長袖",15],  
[40, "女裝 垂墜風襯衫(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000018051/main/first/561/1.jpg", 990,"clothing", "女生長袖",15],  

[41, "女裝 特級極輕羽絨連帽外套", "https://www.uniqlo.com/tw/hmall/test/u0000000017471/main/first/561/1.jpg", 2490,"clothing", "女生大衣",15],  
[42, "女裝 特級極輕羽絨外套", "https://www.uniqlo.com/tw/hmall/test/u0000000017471/main/first/561/1.jpg", 2490,"clothing", "女生大衣",15],  
[43, "女裝 特級極輕羽絨外套", "https://www.uniqlo.com/tw/hmall/test/u0000000017471/main/first/561/1.jpg", 1790,"clothing", "女生大衣",15],  
[44, "女裝 特級極輕羽絨連帽外套", "https://www.uniqlo.com/tw/hmall/test/u0000000017471/main/first/561/1.jpg", 1990,"clothing", "女生大衣",15],
[45, "女裝 極輕羽絨外套", "https://www.uniqlo.com/tw/hmall/test/u0000000017667/main/first/561/1.jpg", 1990,"clothing", "女生大衣",15],  
[46, "女裝 PUFFTECH 輕暖科技布勞森外套(Warm Padded) ", "https://www.uniqlo.com/tw/hmall/test/u0000000017677/main/first/561/1.jpg", 2490,"clothing", "女生大衣",15],  
[47, "女裝 PUFFTECH 輕暖科技寬版大衣(Warm Padded)", "https://www.uniqlo.com/tw/hmall/test/u0000000017667/main/first/561/1.jpg", 2990,"clothing","女生大衣",15],  
[48, "女裝 Hybrid羽絨大衣", "https://www.uniqlo.com/tw/hmall/test/u0000000017797/main/first/561/1.jpg", 3490,"clothing", "女生大衣",15],
[49, "女裝 無縫羽絨連帽外套","https://www.uniqlo.com/tw/hmall/test/u0000000017795/main/first/561/1.jpg", 2490,"clothing", "女生大衣",15],  
[50, "女裝 特級極輕羽絨連帽外套", "https://www.uniqlo.com/tw/hmall/test/u0000000017471/main/first/561/1.jpg", 2499,"clothing", "女生大衣",15],
[51, "女裝 特級極輕羽絨外套", "https://www.uniqlo.com/tw/hmall/test/u0000000017471/main/first/561/1.jpg", 2480,"clothing","女生大衣",15],  
[52, "女裝 針織短版外套" ,"https://www.uniqlo.com/tw/hmall/test/u0000000018304/main/first/561/1.jpg", 990,"clothing", "女生大衣",15],
[53, "女裝 柔軟針織V領長版開襟外套(長袖)" ,"https://www.uniqlo.com/tw/hmall/test/u0000000017667/main/first/561/1.jpg", 990,"clothing", "女生大衣",15],  
[54, "女裝 3D織法舒膚針織開襟外套(長袖)", "https://www.uniqlo.com/tw/hmall/test/u0000000017667/main/first/561/1.jpg", 1290,"clothing", "女生大衣",15],    

[55, "男裝 工裝束口褲(多口袋)", "https://www.uniqlo.com/tw/hmall/test/u0000000018506/main/first/561/1.jpg", 1290,"pants", "褲子",15],
[56, "男裝 打摺寬褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018168/main/first/561/1.jpg", 990,"pants", "褲子",15],
[57, "男裝 打褶寬褲(斜紋磨毛)", "https://www.uniqlo.com/tw/hmall/test/u0000000018168/main/first/561/1.jpg", 990,"pants", "褲子",15],
[58, "男裝 寬版降落傘工裝長褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018511/main/first/561/1.jpg", 1290,"pants", "褲子",15],
[59, "男裝 工裝休閒長褲(多口袋)", "https://www.uniqlo.com/tw/hmall/test/u0000000016774/main/first/561/1.jpg", 1290,"pants", "褲子",15],
[60, "男裝 工裝風多口袋休閒長褲", "https://www.uniqlo.com/tw/hmall/test/u0000000016774/main/first/561/1.jpg", 1290,"pants", "褲子",15],

[61, "男裝 工裝束口褲 ", "https://www.uniqlo.com/tw/hmall/test/u0000000018506/main/first/561/1.jpg", 790,"pants", "褲子",15], 
[62, "男裝 工裝束口褲(多口袋)", "https://www.uniqlo.com/tw/hmall/test/u0000000018506/main/first/561/1.jpg", 1290,"pants", "褲子",15], 
[63, "男裝 特級彈性DRY-EX快乾束口褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018571/main/first/561/1.jpg", 990,"pants", "褲子",15], 
[64, "男裝 特級彈性SKINNY FIT牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018571/main/first/561/1.jpg", 590,"pants", "褲子",15],
[65, "男裝 特級彈性 SKINNY FIT 刷破牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000016753/main/first/561/1.jpg", 1290,"pants", "牛仔褲",15], 
[66, "男裝 特級彈性 SKINNY FIT 牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018151/main/first/561/1.jpg", 1290,"pants", "牛仔褲",15], 
[67, "男裝 特級彈性 SKINNY FIT 牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018151/main/first/561/1.jpg", 1290,"pants", "牛仔褲",15], 
[68, "男裝 特級彈性 SKINNY FIT 牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018151/main/first/561/1.jpg", 590,"pants", "牛仔褲",15],
[69, "男裝 特級彈性 SKINNY FIT 多色牛仔褲",  "https://www.uniqlo.com/tw/hmall/test/u0000000018576/main/first/561/1.jpg", 990,"pants", "牛仔褲",15], 
[70, "男裝 特級彈性 SKINNY FIT 多色牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018576/main/first/561/1.jpg", 1490,"pants", "牛仔褲",15],

[71, "男裝 復古 REGULAR FIT 卡其褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018167/main/first/561/1.jpg", 990,"pants", "卡其褲",15],
[72, "男裝 打摺寬褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018073/main/first/561/1.jpg", 990,"pants", "卡其褲",15],
[73, "男裝 寬版降落傘工裝長褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018089/main/first/561/1.jpg", 790,"pants", "卡其褲",15],
[74, "男裝 SLIM FIT 無褶卡其褲" ,"https://www.uniqlo.com/tw/hmall/test/u0000000017838/main/first/561/1.jpg", 990,"pants", "卡其褲",15],
[75, "男裝 SLIM FIT 卡其褲", "https://www.uniqlo.com/tw/hmall/test/u0000000015529/main/first/561/1.jpg", 1290,"pants", "卡其褲",15],
[76, "男裝 防風彈性 SLIM FIT卡其褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018073/main/first/561/1.jpg", 990,"pants", "卡其褲",15],
[77, "男裝 SLIM FIT 卡其褲", "https://www.uniqlo.com/tw/hmall/test/u0000000015355/main/first/561/1.jpg", 990,"pants", "卡其褲",15],
[78, "男裝 SLIM FIT 卡其褲", "https://www.uniqlo.com/tw/hmall/test/u0000000015355/main/first/561/1.jpg", 790,"pants", "卡其褲",15],
[79, "男裝 寬版卡其褲", "https://www.uniqlo.com/tw/hmall/test/u0000000014663/main/first/561/1.jpg", 1290,"pants", "卡其褲",15],

[80, "女裝 休閒工裝褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018088/main/first/561/1.jpg", 990,"pants", "褲子",15],
[81, "女裝 工裝寬褲(多口袋)", "https://www.uniqlo.com/tw/hmall/test/u0000000018367/main/first/561/1.jpg", 790,"pants", "褲子",15],
[82, "女裝 輕便工作褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018078/main/first/561/1.jpg", 590, "pants","褲子",15],
[83, "女裝 特級彈性柔軟長褲", "https://www.uniqlo.com/tw/hmall/test/u0000000017380/main/first/561/1.jpg", 790,"pants", "褲子",15],
[84, "女裝 特級彈性柔軟長褲", "https://www.uniqlo.com/tw/hmall/test/u0000000015667/main/first/561/1.jpg", 790,"pants", "褲子",15],
[85, "女裝 可機洗針織羅紋長褲", "https://www.uniqlo.com/tw/hmall/test/u0000000015667/main/first/561/1.jpg", 790,"pants", "褲子",15],

[86, "女裝 寬版牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000016801/main/first/561/1.jpg", 790,"pants", "牛仔褲",15],
[87, "女裝 寬版錐形牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000017109/main/first/561/1.jpg", 790,"pants", "牛仔褲",15],
[88, "女裝 直筒牛仔寬褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018194/main/first/561/1.jpg", 1290,"pants", "牛仔褲",15],
[89, "女裝 直筒牛仔寬褲", "https://www.uniqlo.com/tw/hmall/test/u0000000018194/main/first/561/1.jpg", 1290,"pants", "牛仔褲",15],
[90, "女裝 特級彈性牛仔褲(刷破)", "https://www.uniqlo.com/tw/hmall/test/u0000000018170/main/first/561/1.jpg", 1490,"pants", "牛仔褲",15],
[91, "女裝 特級彈性牛仔褲" ,"https://www.uniqlo.com/tw/hmall/test/u0000000017077/main/first/561/1.jpg", 1490,"pants", "牛仔褲",15],
[92, "女裝 特級彈性牛仔褲", "https://www.uniqlo.com/tw/hmall/test/u0000000017076/main/first/561/1.jpg", 1490,"pants", "牛仔褲",15],
[93, "女裝 特級彈性牛仔褲" ,"https://www.uniqlo.com/tw/hmall/test/u0000000017074/main/first/561/1.jpg", 1490,"pants", "牛仔褲",15],
[94, "女裝 特級彈性牛仔褲(刷破)" ,"https://www.uniqlo.com/tw/hmall/test/u0000000018576/main/first/561/1.jpg", 1490,"pants", "牛仔褲",15],


[95, "仿皮弧形肩背包", "https://www.uniqlo.com/tw/hmall/test/u0000000018399/main/first/561/1.jpg", 590,"others", "包包",15],
[96, "抽繩肩背包(小)", "https://www.uniqlo.com/tw/hmall/test/u0000000017853/main/first/561/1.jpg", 590,"others", "包包",15],
[97, "摺疊收納包","https://www.uniqlo.com/tw/hmall/test/u0000000018214/main/first/561/1.jpg", 790,"others", "包包",15],
[98, "工裝2Way包", "https://www.uniqlo.com/tw/hmall/test/u0000000017060/main/first/561/1.jpg", 990,"others", "包包",5],
[99, "購物袋(棉質)" ,"https://www.uniqlo.com/tw/hmall/test/u0000000018368/main/first/561/1.jpg", 79,"others", "包包",5],
[100, "環保袋", "https://www.uniqlo.com/tw/hmall/test/u0000000014957/main/first/561/1.jpg", 79 ,"others", "包包",5],

[101, "設計太陽眼鏡", "https://www.uniqlo.com/tw/hmall/test/u0000000018565/main/first/561/1.jpg", 790,"others", "太陽眼鏡",15],
[102, "威靈頓太陽眼鏡", "https://www.uniqlo.com/tw/hmall/test/u0000000015493/main/first/561/1.jpg", 790,"others", "太陽眼鏡",15],
[103, "波士頓太陽眼鏡", "https://www.uniqlo.com/tw/hmall/test/u0000000018563/main/first/561/1.jpg", 790,"others", "太陽眼鏡",15],
[104, "運動風威靈頓太陽眼鏡","https://www.uniqlo.com/tw/hmall/test/u0000000018560/main/first/561/1.jpg", 790,"others", "太陽眼鏡",5],
[105, "方框太陽眼鏡" ,"https://www.uniqlo.com/tw/hmall/test/u0000000018561/main/first/561/1.jpg", 6111,"others", "太陽眼鏡",5],
[106, "皇冠太陽眼鏡", "https://www.uniqlo.com/tw/hmall/test/u0000000018563/main/first/561/1.jpg", 5300,"others", "太陽眼鏡",5],

[107, "永不過時的美好雙層細鑽耳環", "https://www.gu-global.com/tw/hmall/test/u0000000005649/main/first/561/1.jpg", 190,"others", "耳環",15],
[108, "女裝耳環(針式)", "https://www.gu-global.com/tw/hmall/test/u0000000005649/main/first/561/1.jpg", 190,"others", "耳環",15],

[109, "拼接腰帶", "https://www.uniqlo.com/tw/hmall/test/u0000000017333/main/first/561/1.jpg", 990,"others", "皮帶",15],
[110, "壓線皮帶(義大利皮革)", "https://www.uniqlo.com/tw/hmall/test/u0000000017333/main/first/561/1.jpg", 990,"others", "皮帶",15],
[111, "皮帶(義大利皮革)", "https://www.uniqlo.com/tw/hmall/test/u0000000016760/main/first/561/1.jpg", 990,"others", "皮帶",15],
[112, "男裝仿皮腰帶", "https://www.uniqlo.com/tw/hmall/test/u0000000016760/main/first/561/1.jpg", 990,"others", "皮帶",15],
[113, "男裝仿皮側邊彈性腰帶", "https://www.uniqlo.com/tw/hmall/test/u0000000016760/main/first/561/1.jpg", 990,"others", "皮帶",15],
[114, "男裝復古仿皮腰帶", "https://www.uniqlo.com/tw/hmall/test/u0000000016760/main/first/561/1.jpg", 990,"others", "皮帶",15]];
const myform = document.querySelector('#myform');
const stock = document.querySelector('#myform #stock');
//console.log(ClothingInfos.length)
for(j = 0; j < ClothingInfos.length; j++) {
    let xhr = new XMLHttpRequest()
    let data = ClothingInfos[j]
    //console.log(data)
    xhr.open('GET',"./createtable.php?stock="+JSON.stringify(data))
    xhr.send()
    console.log(JSON.stringify(data));
}