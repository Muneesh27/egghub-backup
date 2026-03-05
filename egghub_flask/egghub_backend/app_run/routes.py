from flask import render_template,flash,redirect,url_for,jsonify
from sqlalchemy import desc,asc,and_
from flask import request
from app_run.app import app
from app_run.models import Explore,SubMenu,Team,Page,News,Events,Funders,CountryDetails,Quiz,OurworkCountry,MythBust,CreativeMedia
from app_run.app import db
import json
import datetime

global fetch_data
fetch_data=[]

@app.route('/search', methods=['POST'])
def search():
        post_data=[]
        added_data_id=[]
        if request.method == 'POST':
                new_str = request.data.decode('utf-8')
                json_value=json.loads(new_str)
                search_value=json_value['searchvalues']
                lower=search_value.lower()
                unique_search=list(set(lower.split()))
                search_data=db.session.query(Explore).filter_by(status='active').all()
                for unique_item in unique_search:
                        for search_iter in search_data:
                                reduce_content=search_iter.post_content.split(" ")

                                tag_lower=search_iter.tags.lower()
                                splitted_data=tag_lower.split(" ")
                                title=search_iter.post_title.lower()
                                if unique_item in title.split(" "):
                                        if(search_iter.id not in added_data_id):
                                                added_data_id.append(search_iter.id)
                                                
                                                fetch_data=[{
                                                                'post_image': search_iter.res_image,
                                                                'post_title': search_iter.post_title,
                                                                'post_head': search_iter.post_head,
                                                                'post_content': " ".join(reduce_content[:60]),
                                                                'post_id':search_iter.id,
                                                                'router_link':search_iter.router_link,
                                                                'page':search_iter.page
                                                        }]

                                                post_data.append(fetch_data[0])
                                head=search_iter.post_head.lower()
                                
                                if unique_item in head.split(" "):
                                        if(search_iter.id not in added_data_id):
                                                added_data_id.append(search_iter.id)
                                                
                                                fetch_data=[{
                                                                'post_image': search_iter.res_image,
                                                                'post_title': search_iter.post_title,
                                                                'post_head': search_iter.post_head,
                                                                'post_content': " ".join(reduce_content[:60]),
                                                                'post_id':search_iter.id,
                                                                'router_link':search_iter.router_link,
                                                                'page':search_iter.page
                                                        }]

                                                post_data.append(fetch_data[0])
                                if unique_item in splitted_data:
                                        if(search_iter.id not in added_data_id):
                                                added_data_id.append(search_iter.id)
                                                
                                                fetch_data=[{
                                                                'post_image': search_iter.res_image,
                                                                'post_title': search_iter.post_title,
                                                                'post_head': search_iter.post_head,
                                                                'post_content': " ".join(reduce_content[:60]),
                                                                'post_id':search_iter.id,
                                                                'router_link':search_iter.router_link,
                                                                'page':search_iter.page
                                                        }]

                                                post_data.append(fetch_data[0])
                
                return jsonify(post_data) 
                
@app.route('/fetchpost', methods=['POST'])
def fetchpost():
        global fetch_data
        if request.method == 'POST':
                new_str = request.data.decode('utf-8')
                json_value=json.loads(new_str)
                result=Explore.query.filter_by(id=json_value).first()
                
                fetch_data=[{
                        'post_image': result.post_image,
                        'post_head': result.post_head,
                        'post_content': result.post_content,
                        'paper_link': result.paper_link,
                        'router_link': result.router_link,
                        'image_type':result.image_type,
                        'page':result.page
                }]
                return jsonify(fetch_data)

@app.route('/pageblurb', methods=['POST'])
def pageblurb():
        page_blurb_data=[]
        if request.method == 'POST':
                new_str = request.data.decode('utf-8')
                
                # json_value=json.loads(new_str)
                result=Explore.query.filter_by(page=new_str).all()
                for search_iter in result:
                        split_blurb=search_iter.blurb_tags.split(",")
                        # print(split_blurb)
                        blurb_data={
                                'post_image': search_iter.res_image,
                                'post_title':search_iter.post_title,
                                'post_head': search_iter.post_head,
                                'post_content': search_iter.post_title,
                                'post_display_content':search_iter.post_display_content,
                                'router_link': search_iter.router_link,
                                'blurb_tag':split_blurb,
                                'post_id':search_iter.id
                        }
                        
                        page_blurb_data.append(blurb_data)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(page_blurb_data)

@app.route('/pageblurbtest', methods=['POST'])
def pageblurbtest():
        page_blurb_data=[]
        if request.method == 'POST':
                new_str = request.data.decode('utf-8')
                
                # json_value=json.loads(new_str)
                result=Explore.query.filter_by(page=new_str).all()
                for search_iter in result:
                        reduce_content=search_iter.post_content.split(" ")
                        content_length=150
                        split_blurb=search_iter.blurb_tags.split(",")
                        
                        if(62>=len(search_iter.post_head)>=30):
                                content_length=130
                        elif(120>=len(search_iter.post_head)>62):
                                
                                content_length=120
                        elif(164>=len(search_iter.post_head)>120):
                                content_length=95
                        elif(len(search_iter.post_head)>164):
                                
                                content_length=72
                        # print(split_blurb)
                        blurb_data={
                                'post_image': search_iter.res_image,
                                'post_title':search_iter.post_title,
                                'post_head': search_iter.post_head,
                                'post_content': " ".join(reduce_content[:content_length]),
                                'post_display_content':search_iter.post_display_content,
                                'router_link': search_iter.router_link,
                                'blurb_tag':split_blurb,
                                'post_id':search_iter.id
                        }
                        
                        page_blurb_data.append(blurb_data)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(page_blurb_data)


@app.route('/newsblurb', methods=['POST'])
def newsblurb():
        news_blurb_data=[]
        if request.method == 'POST':
                # new_str = request.data.decode('utf-8')
                # json_value=json.loads(new_str)
                # result=News.query.all()
                result = db.session.query(News).filter_by(status="active").order_by(desc(News.id))
                # result=News.query.filter_by(id=1).all()
                for search_iter in result:
                    blurb_data={
                                'image': search_iter.image,
                                'title':search_iter.title,
                                'news_date': search_iter.news_date,
                                'content': search_iter.content,
                                'link':search_iter.link
                        }    
                        

                    news_blurb_data.append(blurb_data)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(news_blurb_data)

@app.route('/newsblurbtest', methods=['POST'])
def newsblurbtest():
        news_blurb_data=[]
        if request.method == 'POST':
                # new_str = request.data.decode('utf-8')
                # json_value=json.loads(new_str)
                # result=News.query.all()
                result = db.session.query(News).order_by(desc(News.id))
                # result=News.query.filter_by(id=1).all()
                for search_iter in result:
                    blurb_data={
                                'image': search_iter.image,
                                'title':search_iter.title,
                                'news_date': search_iter.news_date,
                                'content': search_iter.content,
                                'link':search_iter.link
                        }    
                        

                    news_blurb_data.append(blurb_data)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(news_blurb_data)

@app.route('/eventsblurb', methods=['POST'])
def eventsblurb():
        events_blurb_data=[]
        if request.method == 'POST':
                # new_str = request.data.decode('utf-8')
                # json_value=json.loads(new_str)
                result=Events.query.filter_by(status='active').all()
                # result=News.query.filter_by(id=1).all()
                for search_iter in result:
                    blurb_data={
                                'image': search_iter.image,
                                'title':search_iter.title,
                                'event_type': search_iter.event_type,
                                'location1': search_iter.location1,
                                'location2': search_iter.location2,
                                'location3': search_iter.location3,
                                'content': search_iter.content,
                                'link':search_iter.link
                        }    
                        

                    events_blurb_data.append(blurb_data)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(events_blurb_data)

@app.route('/eventsblurbtest', methods=['POST'])
def eventsblurbtest():
        events_blurb_data=[]
        if request.method == 'POST':
                # new_str = request.data.decode('utf-8')
                # json_value=json.loads(new_str)
                result=Events.query.all()
                # result=News.query.filter_by(id=1).all()
                for search_iter in result:
                    blurb_data={
                                'image': search_iter.image,
                                'title':search_iter.title,
                                'event_type': search_iter.event_type,
                                'location1': search_iter.location1,
                                'location2': search_iter.location2,
                                'location3': search_iter.location3,
                                'content': search_iter.content,
                                'link':search_iter.link
                        }    
                        

                    events_blurb_data.append(blurb_data)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(events_blurb_data)

@app.route('/quiz', methods=['POST'])
def quiz():
        quiz_data=[]
        if request.method == 'POST':
                # result = db.session.query(Quiz).order_by(Quiz.order_id).all()
                result = Quiz.query.order_by(Quiz.order_id).all()
                for search_iter in result:
                        question_options = search_iter.options.split("#")
                        question_options_images = search_iter.option_images.split("#")
                        each_quiz={
                                'question': search_iter.question,
                                'option':question_options,
                                'option_images': question_options_images,
                                'answer': search_iter.answer,
                                'explanation':search_iter.explanation
                        }
                        quiz_data.append(each_quiz)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(quiz_data)

@app.route('/subtabs', methods=['POST'])
def subtabs():
        sub_data=[]
        if request.method == 'POST':
                new_str = request.data.decode('utf-8')
                result=SubMenu.query.order_by(SubMenu.priority).filter_by(page=new_str).all()
                
                for result_iter in result:

                        sub={
                                'subtabs':result_iter.subtabs,
                                'subtabroute':result_iter.subtabroute
                                }
                        sub_data.append(sub)
                
                return jsonify(sub_data) 


@app.route('/team', methods=['POST'])
def team():
        team_data=[]
        if request.method == 'POST':
                # new_str = request.data.decode('utf-8')
                result=Team.query.order_by(Team.priority).all()
                
                for result_iter in result:

                        sub={
                                'team_image':result_iter.image,
                                'team_name':result_iter.name,
                                'team_designation':result_iter.designation,
                                'priority':result_iter.priority,
                                }
                        team_data.append(sub)
                
                return jsonify(team_data) 

@app.route('/relatedteam', methods=['POST'])
def relatedteam():
        team_data=[]
        if request.method == 'POST':
                new_str = request.data.decode('utf-8')
                # result=Team.query.order_by(Team.priority).all()
                result=Team.query.filter_by(priority__in=[new_str]).all()
                for result_iter in result:

                        sub={
                                'team_image':result_iter.image,
                                'team_name':result_iter.name,
                                'team_designation':result_iter.designation,
                                }
                        team_data.append(sub)
                
                return jsonify(team_data)

@app.route('/teammember', methods=['POST'])
def teammember():
        team_member=[]
        if request.method == 'POST':
                new_str = request.data.decode('utf-8')
                result=Team.query.filter_by(name=new_str).first()
                
                team_member=[{
                        'image': result.image,
                        'name': result.name,
                        'designation': result.designation,
                        'description': result.description,
                        'social': result.social,
                        'social_type':result.social_type,
                        'previous':result.previous,
                        'next_link':result.next_link,
                        'priority':result.priority,
                }]
                return jsonify(team_member)

@app.route('/egg_country', methods=['POST'])
def egg_country():
        country_data = []
        if request.method == 'POST':
                page_name = request.data.decode('utf-8')
                result = OurworkCountry.query.filter_by(page=page_name).all()
                for search_iter in result:
                        each_funder={
                                'country_name': search_iter.country_name,
                                'short_desc':search_iter.short_desc
                        }
                        country_data.append(each_funder)
                
                return jsonify(country_data)

@app.route('/page', methods=['POST'])
def page():
        
        if request.method == 'POST':
                new_str = request.data.decode('utf-8')
                result=Page.query.filter_by(page=new_str).first()
                page_Data=[{
                        'page': result.page,
                        'image': result.image,
                        'head': result.head,
                        'sub_head': result.sub_head,
                        'page_content': result.page_content,
                        'second_content': result.second_content
                }]
                
                return jsonify(page_Data)

@app.route('/powder_country', methods=['POST'])
def powder_country():
        country_data=[]
        if request.method == 'POST':
                # result = db.session.query(OurworkCountry).all()
                post_data = json.loads(request.data.decode('utf-8'))

                result = OurworkCountry.query.filter_by(country_name=post_data['country_name'],page=post_data['page']).first()
                # related_link = result.related_link.split("#")
                # related_heading = result.related_heading.split("#")
                # related_text = result.related_text.split("#")
                each_funder={
                        'image': result.image,
                        'desc':result.description,
                        'country_name':result.country_name,
                        # 'related_text':related_text,
                        # 'related_link': related_link,
                        # 'related_heading': related_heading,
                        'heading':result.heading,
                        'content1':result.content1,
                        'content2':result.content2,
                        'page':result.page
                }
                country_data.append(each_funder)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(country_data)


@app.route('/funders', methods=['POST'])
def funders():
        funder_data=[]
        if request.method == 'POST':
                result = db.session.query(Funders).order_by(asc(Funders.order_id)).all()

                for search_iter in result:
                        each_funder={
                                'path': search_iter.path,
                                'link_address':search_iter.link_address,
                                'logo_name': search_iter.logo_name,
                                'width':search_iter.width
                        }
                        funder_data.append(each_funder)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(funder_data)


@app.route('/country', methods=['POST'])
def country():
        if request.method == 'POST':
                post_data = json.loads(request.data.decode('utf-8'))
                result=CountryDetails.query.filter_by(country_name=post_data['country_name'],parent_link=post_data['parent_link']).first()
                
                page_Data=[{
                        'id':result.id,
                        'country_name': result.country_name,
                        'country_image': result.country_image,
                        'parent_link': result.parent_link,
                        'country_desc': result.country_desc,
                        'comp_profile_head': result.comp_profile_head,
                        'comp_profile_desc':result.comp_profile_desc,
                        'country_lable': result.country_lable,
                        'related_country1':result.related_country1,
                        'related_country2':result.related_country2,
                        'related_image1':result.related_image1,
                        'related_image2':result.related_image2
                }]
                
                return jsonify(page_Data)

@app.route('/myth_bust', methods=['GET'])
def myth_bust():
        myth_data=[]
        if request.method == 'GET':
                result = db.session.query(MythBust).order_by(asc(MythBust.order_id)).all()

                for search_iter in result:
                        each_funder={
                                'image': search_iter.image,
                                'title':search_iter.title,
                                'description': search_iter.description,
                                'link':search_iter.link,
                                'source':search_iter.myth_source
                        }
                        myth_data.append(each_funder)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(myth_data)

@app.route('/creative_media', methods=['GET'])
def creative_media():
        myth_data=[]
        if request.method == 'GET':
                result = db.session.query(CreativeMedia).order_by(asc(CreativeMedia.order_id)).all()

                for search_iter in result:
                        each_funder={
                                'image': search_iter.image,
                                'title':search_iter.title,
                                'description': search_iter.description,
                                'long_description':search_iter.long_description
                        }
                        myth_data.append(each_funder)
                # print(len(page_blurb_data[0]['post_content']))
                return jsonify(myth_data)